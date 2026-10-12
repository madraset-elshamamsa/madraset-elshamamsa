<?php
require_once __DIR__ . '/StaffAuthorization.php';

final class PdoClassRepository
{
    public function __construct(private PDO $db) {}
    private function query(string $sql, array $args = []): PDOStatement
    {
        $s=$this->db->prepare($sql); $s->execute($args); return $s;
    }
    public function ready(): void
    {
        if ((int)$this->query('SELECT version FROM el_staff_schema WHERE id=1')->fetchColumn() !== 1) {
            throw new QuizException('Staff system unavailable',503);
        }
    }
    public function transaction(callable $fn): mixed
    {
        $this->db->beginTransaction();
        try { $result=$fn(); $this->db->commit(); return $result; }
        catch (Throwable $e) { if ($this->db->inTransaction()) $this->db->rollBack(); throw $e; }
    }
    public function staff(int $actor): ?array
    {
        return $this->query('SELECT s.role,s.active FROM el_staff_accounts s JOIN BasicInfo b ON b.UserID=s.user_id WHERE s.user_id=?',[$actor])->fetch(PDO::FETCH_ASSOC) ?: null;
    }
    public function assigned(int $actor,int $class): bool
    {
        return (bool)$this->query('SELECT 1 FROM el_teacher_class_access WHERE user_id=? AND class_year_id=? AND active=1',[$actor,$class])->fetchColumn();
    }
    /** Lock grants before rechecking them inside a mutation transaction. */
    public function lockActor(int $actor,int $class=0): void
    {
        $this->query('SELECT user_id FROM el_staff_accounts WHERE user_id=? FOR UPDATE',[$actor])->fetchAll();
        if ($class) $this->query('SELECT user_id FROM el_teacher_class_access WHERE user_id=? AND class_year_id=? FOR UPDATE',[$actor,$class])->fetchAll();
    }
    public function account(int $id): ?array
    {
        $row=$this->query('SELECT UserID AS account_id,FirstName,LastName FROM BasicInfo WHERE UserID=?',[$id])->fetch(PDO::FETCH_ASSOC);
        return $row ? ['account_id'=>(int)$row['account_id'],'name'=>trim($row['FirstName'].' '.$row['LastName'])] : null;
    }
    public function context(int $actor,string $role): array
    {
        $where=$role==='coordinator'?'':' WHERE EXISTS (SELECT 1 FROM el_teacher_class_access t WHERE t.class_year_id=c.id AND t.user_id=? AND t.active=1)';
        $classes=$this->query('SELECT c.id,c.name,c.academic_year_id,c.revision,y.label,y.starts_on,y.ends_before FROM el_class_years c JOIN el_academic_years y ON y.id=c.academic_year_id'.$where.' ORDER BY y.starts_on DESC,c.name,c.id',$role==='coordinator'?[]:[$actor])->fetchAll(PDO::FETCH_ASSOC);
        foreach ($classes as &$class) {
            foreach (['id','academic_year_id'] as $key) $class[$key]=(int)$class[$key];
            $class['courses']=$this->classCourses($class['id']);
        }
        unset($class);
        $result=['role'=>$role,'classes'=>$classes];
        if ($role==='coordinator') {
            $result['years']=$this->query('SELECT id,label,starts_on,ends_before FROM el_academic_years ORDER BY starts_on DESC,id')->fetchAll(PDO::FETCH_ASSOC);
            $result['courses']=$this->query('SELECT id,name FROM el_courses ORDER BY name,id')->fetchAll(PDO::FETCH_ASSOC);
            $result['teachers']=$this->query("SELECT user_id,active FROM el_staff_accounts WHERE role='teacher' ORDER BY user_id")->fetchAll(PDO::FETCH_ASSOC);
            $result['assignments']=$this->query('SELECT user_id,class_year_id,active FROM el_teacher_class_access ORDER BY class_year_id,user_id')->fetchAll(PDO::FETCH_ASSOC);
        }
        return $result;
    }
    public function classCourses(int $class): array
    {
        return $this->query('SELECT c.id,c.name FROM el_class_year_courses cc JOIN el_courses c ON c.id=cc.course_id WHERE cc.class_year_id=? ORDER BY c.name,c.id',[$class])->fetchAll(PDO::FETCH_ASSOC);
    }
    public function classYear(int $class,bool $lock=false): ?array
    {
        return $this->query('SELECT c.id,c.name,c.academic_year_id,c.revision,y.label,y.starts_on,y.ends_before FROM el_class_years c JOIN el_academic_years y ON y.id=c.academic_year_id WHERE c.id=?'.($lock?' FOR UPDATE':''),[$class])->fetch(PDO::FETCH_ASSOC) ?: null;
    }
    public function roster(int $class,int $offset,int $limit): array
    {
        // Limits are validated integers, not user SQL fragments.
        return $this->query('SELECT id,name,account_id,revision FROM el_class_roster WHERE class_year_id=? ORDER BY id LIMIT '.(int)$limit.' OFFSET '.(int)$offset,[$class])->fetchAll(PDO::FETCH_ASSOC);
    }
    public function entry(int $class,int $id,bool $lock=false): ?array
    {
        return $this->query('SELECT id,name,account_id,revision FROM el_class_roster WHERE class_year_id=? AND id=?'.($lock?' FOR UPDATE':''),[$class,$id])->fetch(PDO::FETCH_ASSOC) ?: null;
    }
    public function audit(int $actor,string $action,?int $class,array $before,array $after): void
    {
        $this->query('INSERT INTO el_staff_audit (actor_id,action,class_year_id,before_json,after_json,created_at) VALUES (?,?,?,?,?,?)',[$actor,$action,$class,json_encode($before,JSON_UNESCAPED_UNICODE|JSON_THROW_ON_ERROR),json_encode($after,JSON_UNESCAPED_UNICODE|JSON_THROW_ON_ERROR),(new DateTimeImmutable('now',new DateTimeZone('Africa/Cairo')))->format('Y-m-d H:i:s')]);
    }
    public function setTeacher(int $user,bool $active): void
    {
        $old=$this->query('SELECT role FROM el_staff_accounts WHERE user_id=? FOR UPDATE',[$user])->fetchColumn();
        if ($old==='coordinator') throw new QuizException('Coordinator provisioning is offline only',409);
        $this->query("INSERT INTO el_staff_accounts (user_id,role,active) VALUES (?,'teacher',?) ON DUPLICATE KEY UPDATE active=VALUES(active)",[$user,$active?1:0]);
    }
    public function setAssignment(int $user,int $class,bool $active): void
    {
        $this->query('INSERT INTO el_teacher_class_access (user_id,class_year_id,active) VALUES (?,?,?) ON DUPLICATE KEY UPDATE active=VALUES(active)',[$user,$class,$active?1:0]);
    }
    public function createYear(string $label,string $start,string $end): int
    {
        $this->query('INSERT INTO el_academic_years (label,starts_on,ends_before) VALUES (?,?,?)',[$label,$start,$end]); return (int)$this->db->lastInsertId();
    }
    public function createClass(int $year,string $name): int
    {
        if (!$this->query('SELECT id FROM el_academic_years WHERE id=? FOR UPDATE',[$year])->fetchColumn()) throw new QuizException('Year not found',404);
        $this->query('INSERT INTO el_class_years (academic_year_id,name) VALUES (?,?)',[$year,$name]); return (int)$this->db->lastInsertId();
    }
    public function addCourse(int $class,int $course): void
    {
        if (!$this->query('SELECT id FROM el_courses WHERE id=?',[$course])->fetchColumn()) throw new QuizException('Course not found',404);
        $this->query('INSERT INTO el_class_year_courses (class_year_id,course_id) VALUES (?,?)',[$class,$course]);
        $this->query('UPDATE el_class_years SET revision=revision+1 WHERE id=?',[$class]);
    }
    public function addEntry(int $class,string $name): int
    {
        $this->query('INSERT INTO el_class_roster (class_year_id,name) VALUES (?,?)',[$class,$name]); return (int)$this->db->lastInsertId();
    }
    public function updateEntry(int $class,int $id,string $name,?int $account): void
    {
        $this->query('UPDATE el_class_roster SET name=?,account_id=?,revision=revision+1 WHERE class_year_id=? AND id=?',[$name,$account,$class,$id]);
    }
}
