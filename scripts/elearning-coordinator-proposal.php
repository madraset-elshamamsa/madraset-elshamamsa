<?php
/** Offline proposal only: no connection, execution, role inference or publication. */
if (PHP_SAPI!=='cli') { http_response_code(404); exit; }
$id=$argv[1]??'';
if (count($argv)!==2 || !preg_match('/^[1-9][0-9]{0,9}$/D',$id) || (int)$id>2147483647) {
    fwrite(STDERR,"Usage: php scripts/elearning-coordinator-proposal.php <stable-account-id>\n"); exit(1);
}
$id=(int)$id;
echo "-- REVIEW ONLY: coordinator provisioning for account $id\n";
echo "-- Confirm identity, target DB, migration 014, backup and restore readiness.\n";
echo "-- SELECT low risk; guarded INSERT/UPDATE medium risk; explicit transaction.\n";
echo "SELECT UserID, FirstName, LastName FROM BasicInfo WHERE UserID=$id;\n";
echo "SELECT user_id, role, active FROM el_staff_accounts WHERE user_id=$id;\n";
echo "START TRANSACTION;\n";
echo "INSERT INTO el_staff_accounts (user_id,role,active)\nSELECT UserID,'coordinator',1 FROM BasicInfo WHERE UserID=$id\nON DUPLICATE KEY UPDATE role='coordinator',active=1;\n";
echo "SELECT user_id,role,active FROM el_staff_accounts WHERE user_id=$id;\n";
echo "-- Verify exactly the intended account before a human COMMIT or ROLLBACK.\n";
echo "-- No COMMIT is emitted. Reversal requires reviewed deactivation/restoration\n-- of the recorded prior role/state; never alter attempts or remove audit history.\n";
