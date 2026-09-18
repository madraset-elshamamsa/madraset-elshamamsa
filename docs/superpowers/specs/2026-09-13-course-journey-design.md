# Course Journey Home Screen Design

## Purpose

Replace the configured course lesson list with an immersive, Arabic-first journey while preserving the existing list as progressive enhancement and as the default for courses without a journey configuration.

The pilot is `coptic-primary-1-2`. Its visual world is an Egyptian monastery garden with the friendliness and lived-in warmth of the approved village concept. The journey remains reverent, readable, and suitable for first- and second-grade learners.

## Experience

- The page opens as a full-viewport illustrated world with a compact course bar.
- Published lessons remain ordinary links. Completion only changes their visual state and the recommended next stop; nothing is locked.
- Desktop uses a winding route across the landscape. Mobile reflows the same stops into a vertical path.
- A list-view control exposes the server-rendered lesson list at any time.
- The first visit presents `ابدأ الرحلة`. Activating it enables a procedural garden soundscape. Mute and volume preferences persist locally.
- Day and night art share the same route geometry. The active site theme selects the matching background.

## Architecture

`elearning/journeys/course-journeys.php` is a reviewed registry keyed by course slug. The shared course template combines that configuration with live lesson rows and emits a sanitized `window.ElearningJourney` object. `elearning-journey.js` handles progressive enhancement, progress hydration, route geometry, state, sound, and controls. `elearning-journey.css` owns only the scoped journey presentation.

Unconfigured courses, missing configurations, missing artwork, API failures, and disabled JavaScript all leave the existing lesson list usable. No SQL, progress API, or lesson-routing behavior changes.

## Visual System

- Day: Nile-turquoise sky, garden green, limestone, Coptic burgundy, school blue, and lesson gold.
- Night: deep school navy, moonlit limestone, softened garden green, and restrained gold highlights.
- Course backgrounds are raster illustrations; route lines, state rings, copy, and controls remain semantic HTML/CSS/SVG.
- Known pilot lessons receive tailored transparent landmarks. Unknown future lessons receive a neutral garden-pavilion landmark.
- Motion is limited to state communication and quiet atmosphere: route reveal, active-stop pulse, progress state changes, birds/leaves, and a small completion celebration. Reduced motion removes all looping and travel effects.

## Accessibility and Performance

- RTL is primary; Coptic strings retain their own `lang` and direction where present.
- All controls and lesson stops are keyboard reachable, visibly focused, and at least 44px square on coarse pointers.
- Status is conveyed by icon, text, and accessible name—not color alone.
- Decorative artwork has empty alternative text; meaningful lesson links expose lesson names and states.
- Only the active day/night background is loaded. Artwork uses modern compressed formats and intrinsic dimensions.

## Preserved Directions

The approved concept sheet is stored under `docs/Platform/design-assets/`. Garden and village directions are intended for younger courses; the illuminated-manuscript direction is reserved for older learners.

## Full Curriculum Destination

The Coptic primary 1–2 endpoint follows the four units in `manhag/L2-Primary-1&2_v3.pdf`: `ليه أتعلم قبطي؟`, `الحروف`, `كلمات للمحادثة`, and `الأرقام`. The registry reserves four distinct destinations and matches published rows by approved title or known slug. It does not create, publish, or fabricate lesson links. The introductory and numbers slug aliases are provisional presentation matches, not content publication contracts.

The revised world pair includes four connected garden clearings. Purpose uses a manuscript-and-bell bench; letters use illuminated letter tablets; conversation uses a welcoming garden arch; numbers use a ten-bead abacus. Additional published lessons retain their actual title and generic pavilion artwork. More than four published stops switch to an ordered, scrolling extended path on desktop; mobile always uses the vertical journey. Progress counts published stops only.

Taqs and Alhan in the same curriculum are separate future courses, not extra stops in this Coptic course. Younger Taqs journeys can use village/church destinations, younger Alhan journeys garden/music destinations, and older Coptic/Taqs/Alhan courses can use the quieter manuscript direction. Age-tier decisions should be reviewed with the course owner rather than inferred from subject alone.

## Artwork Production and Review

The built-in image generation tool produced the four-unit world as an edit of the approved day composition, then produced night as a lighting-only edit of that exact world. Prompts required warm Egyptian monastery-garden storybook illustration, a lower-right-to-upper-left route with four clearings, no readable text or UI, and consistent church/Nile/village geometry. Transparent landmark prompts required matching gouache texture: an open decorated manuscript and gentle bell for purpose; an abacus with ten beads in two rows of five for numbers. Outputs were inspected and converted to WebP; originals and the three-direction concept sheet remain preserved.

Active assets are `world-day-v2.webp`, `world-night-v2.webp`, `landmark-why-coptic.webp`, `landmark-letters.webp`, `landmark-conversation.webp`, and `landmark-numbers.webp` under the pilot asset directory. Human visual and Coptic cultural review is required before release; decorative generated manuscript marks are not instructional text.
