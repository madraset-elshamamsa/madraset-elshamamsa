-- Review only, 2026-11-29. Purpose: remove associated rows when BasicInfo is deleted.
-- Human application only. Read the README and finish the separate preflight.
-- Every ALTER is high risk and may commit independently. Run one reviewed ALTER
-- at a time. Stop on any error or warning and compare the actual schema before retry.
-- Keep foreign_key_checks enabled. This file contains no orphan-row cleanup.
-- Verify BasicInfo is InnoDB before any ALTER. Stop for a separate review if the
-- live parent differs from the production InnoDB definition recorded on 2026-10-26.
-- Lowercase constraint names are unique within this proposal. Check live names too.

-- Legacy favorites, learning history, and quiz counters. MySQL creates a supporting
-- child index if none already starts with the account ID. For a child confirmed
-- already InnoDB, omit ENGINE = InnoDB during review to avoid a needless rebuild.
ALTER TABLE LikedAl7an
    ENGINE = InnoDB,
    ADD CONSTRAINT fk_ad_likedal7an_account
        FOREIGN KEY (UserID) REFERENCES BasicInfo (UserID) ON DELETE CASCADE;

ALTER TABLE LikedArticles
    ENGINE = InnoDB,
    ADD CONSTRAINT fk_ad_likedarticles_account
        FOREIGN KEY (UserID) REFERENCES BasicInfo (UserID) ON DELETE CASCADE;

ALTER TABLE LikedCartoon
    ENGINE = InnoDB,
    ADD CONSTRAINT fk_ad_likedcartoon_account
        FOREIGN KEY (UserID) REFERENCES BasicInfo (UserID) ON DELETE CASCADE;

ALTER TABLE LikedQuotes
    ENGINE = InnoDB,
    ADD CONSTRAINT fk_ad_likedquotes_account
        FOREIGN KEY (UserID) REFERENCES BasicInfo (UserID) ON DELETE CASCADE;

ALTER TABLE LikedSeneksar
    ENGINE = InnoDB,
    ADD CONSTRAINT fk_ad_likedseneksar_account
        FOREIGN KEY (UserID) REFERENCES BasicInfo (UserID) ON DELETE CASCADE;

ALTER TABLE LikedVerses
    ENGINE = InnoDB,
    ADD CONSTRAINT fk_ad_likedverses_account
        FOREIGN KEY (UserID) REFERENCES BasicInfo (UserID) ON DELETE CASCADE;

ALTER TABLE LikedWa3zat
    ENGINE = InnoDB,
    ADD CONSTRAINT fk_ad_likedwa3zat_account
        FOREIGN KEY (UserID) REFERENCES BasicInfo (UserID) ON DELETE CASCADE;

ALTER TABLE LearntAl7an
    ENGINE = InnoDB,
    ADD CONSTRAINT fk_ad_learntal7an_account
        FOREIGN KEY (UserID) REFERENCES BasicInfo (UserID) ON DELETE CASCADE;

ALTER TABLE LearntCopticLessons
    ENGINE = InnoDB,
    ADD CONSTRAINT fk_ad_learntcopticlessons_account
        FOREIGN KEY (UserID) REFERENCES BasicInfo (UserID) ON DELETE CASCADE;

ALTER TABLE QuestionsAnswers
    ENGINE = InnoDB,
    ADD CONSTRAINT fk_ad_questionsanswers_account
        FOREIGN KEY (UserID) REFERENCES BasicInfo (UserID) ON DELETE CASCADE;

ALTER TABLE QuestionsAnswersFeb20192
    ENGINE = InnoDB,
    ADD CONSTRAINT fk_ad_questionsanswersfeb20192_account
        FOREIGN KEY (UserID) REFERENCES BasicInfo (UserID) ON DELETE CASCADE;

ALTER TABLE eLearning_Liked_Taqs_Lessons
    ENGINE = InnoDB,
    ADD CONSTRAINT fk_ad_elearning_liked_taqs_lessons_account
        FOREIGN KEY (UserID) REFERENCES BasicInfo (UserID) ON DELETE CASCADE;

-- Current eLearning tables. A table from an optional migration may be absent.
-- Skip a confirmed absent table and carry the FK into its installation proposal.
-- A verified equivalent account FK can be retained under its existing name.
ALTER TABLE el_user_progress
    ADD CONSTRAINT fk_ad_el_user_progress_account
        FOREIGN KEY (user_id) REFERENCES BasicInfo (UserID) ON DELETE CASCADE;

ALTER TABLE el_quiz_attempts
    ADD CONSTRAINT fk_ad_el_quiz_attempts_account
        FOREIGN KEY (user_id) REFERENCES BasicInfo (UserID) ON DELETE CASCADE;

ALTER TABLE el_course_enrollments
    ADD CONSTRAINT fk_ad_el_course_enrollments_account
        FOREIGN KEY (user_id) REFERENCES BasicInfo (UserID) ON DELETE CASCADE;

ALTER TABLE el_gamification_preferences
    ADD CONSTRAINT fk_ad_el_gamification_preferences_account
        FOREIGN KEY (user_id) REFERENCES BasicInfo (UserID) ON DELETE CASCADE;

ALTER TABLE el_learning_days
    ADD CONSTRAINT fk_ad_el_learning_days_account
        FOREIGN KEY (user_id) REFERENCES BasicInfo (UserID) ON DELETE CASCADE;

ALTER TABLE el_weekly_progress
    ADD CONSTRAINT fk_ad_el_weekly_progress_account
        FOREIGN KEY (user_id) REFERENCES BasicInfo (UserID) ON DELETE CASCADE;

ALTER TABLE el_user_badges
    ADD CONSTRAINT fk_ad_el_user_badges_account
        FOREIGN KEY (user_id) REFERENCES BasicInfo (UserID) ON DELETE CASCADE;
