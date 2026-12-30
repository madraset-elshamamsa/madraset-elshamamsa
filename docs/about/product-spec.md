# Product Spec

> Last updated: 2026-12-30 | Status: Active

## Summary

What Madraset El Shamamsa is for, what it has to do well, and what it leaves out. The
[design decisions](design-decisions.md) explain how it is built to do that, and
[Technical Architecture](architecture.md) describes the parts.

## The problem

Coptic hymns, rites and language are mostly passed on in person, by a teacher in a church.
Someone who wants to prepare, revise or catch up needs the texts, the recordings and the
explanations in one place, in Arabic they understand, on the phone they already have.

The site started in 2016 for one Sunday School for deacons. It now has more than 1,100 pages,
and about 250,000 people used it in 2025.

## Who it serves

| People | What they come for |
| --- | --- |
| Deacons and hymn learners | A hymn's text, recording and hazzat, found by name, occasion or level |
| Children in Sunday School | Short lessons, activities and quizzes that suit their age |
| Servants (teachers) | Material to teach from, and results that show where a class needs help |
| Families and readers | Articles on rites, history, the Bible and the saints |
| Visitors with a question | A short answer with a link to the page behind it |

## What it has to do

1. **Read well in Arabic.** Right-to-left layout first, with Coptic in Unicode and its own font.
2. **Work on a phone and a slow connection.** The text is in the first response, before any
   JavaScript runs. Large media is served separately.
3. **Be found.** Each page has its own address, title and description, and the site has its own
   search.
4. **Feel like one site.** Libraries hold different things but share navigation and layout.
5. **Stay open to everyone.** Reading needs no account. An account adds progress, history and
   quiz results.
6. **Keep reading when offline.** Pages already visited, and the main library pages, can be opened
   without a connection.
7. **Protect learners.** Quiz answers stay on the server until a quiz is submitted, and class
   reports are visible only to servants with access to that course.

## Main parts

- **Libraries:** hymns, rites, Coptic, church history, Bible, sermons, saints' sayings and more.
- **eLearning:** courses, lessons, practice activities, optional quizzes, progress, badges and
  class reports.
- **Ask Zico:** answers questions from the site's own content, and has its own
  [product spec](https://github.com/madraset-elshamamsa/ask-zico/blob/main/docs/product-spec.md).
- **Search, notifications and an installable app.**

## How learning should feel

- A quiz is optional and never blocks the next lesson. Finishing a quiz doesn't mark a lesson as
  done, and it isn't a school grade.
- There is no timer and no score for speed. A learner can try three times, and sees explanations
  after each submission.
- Nothing in a course is locked. The journey view suggests the next lesson, and a plain list is
  always available.
- Practice activities are ungraded and separate from quizzes.

## Out of scope

- Replacing the teacher or the church service.
- Machine-translating the content. Religious texts need a human reviewer in each language.
- Reuse of the content by others. The code is open; the [content is not](../../CONTENT-LICENSE.md).

## How we judge it

- The main text of a page is readable without JavaScript.
- Personal pages and private APIs are never cached publicly.
- Pages people use are checked on a phone, by keyboard, and with reduced motion.
- Hymn, rite and Coptic content is reviewed by a person before it is published.

## Known gaps

- Some older pages still use inline scripts, so the Content Security Policy isn't strict yet.
- Performance has no regular, repeatable measurement yet.

## Related files

- [Performance](performance-ssr-cdn.md) and [Security](security.md)
- [eLearning plan](../content/elearning-platform.md)
- [Offline reading plan](../Platform/pwa-offline-plan.md)
