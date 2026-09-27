# Weekly announcements

> Last updated: 2026-09-27 | Status: Active

The shared banner displays the existing database-driven site announcement plus independently maintained YouTube and SoundCloud items. At 992px and above, items appear in equal RTL columns. Smaller screens show one item at a time, rotating every seven seconds with subtle overlaid previous/next arrows matching AboutUs. There is no dots toolbar or Stop button. Reduced-motion preferences disable automatic rotation while preserving manual navigation.

## Weekly editing

Edit [media-announcements.json](../../madraset-elshamamsa.com/api/data/media-announcements.json). Each platform has `enabled`, `title`, `description`, and `url`:

- Set `enabled` to the JSON boolean `true` to publish an item, or `false` to hide it.
- Supply a nonempty plain-text title and an HTTPS media URL for the corresponding platform. Description is optional plain text. Write Arabic directly in UTF-8.
- YouTube hosts: `youtube.com`, `www.youtube.com`, `m.youtube.com`, `youtu.be`.
- SoundCloud hosts: `soundcloud.com`, `www.soundcloud.com`, `m.soundcloud.com`, `on.soundcloud.com`.
- Deploy the file through the normal site deployment. Each item stays visible until replaced or disabled; there are no scheduled dates or automatic feed integrations.

Enable each media entry only after supplying its real title and media URL. Changes to one platform do not affect the other. HTML in media titles/descriptions is displayed as text. Links open in a new tab.

## API and compatibility

[The announcement endpoint](../../madraset-elshamamsa.com/api/endpoints/announcement.php) retains `socialDbName`, `socialBgName`, `socialBadgeText`, and `socialMessage` and adds `items` in site → YouTube → SoundCloud order. The site item retains its existing HTML message and category badge. All cards share a neutral MDB body background; category color is confined to the badge. Media items contain `type`, `title`, `description`, and `url`.

Disabled or invalid entries are omitted. Missing/unreadable/malformed JSON does not suppress the site item. A failed API request hides the empty banner. The database selection and fallback announcement are unchanged.

## Verification

From `madraset-elshamamsa.com/`:

```powershell
php -l api/endpoints/announcement.php
php -l common/announcement.php
npm run build
```

Temporary API and browser verification cases are local-only and must not be committed or uploaded. Use mocked API responses and a fake database configuration rather than changing production data.

## MDB-first styling

Spacing, typography, borders, colors, buttons, and visibility use bundled MDB utilities. YouTube and SoundCloud use the same Font Awesome brand icons as the footer. The shared `frontend/styles/app.css` remains the stylesheet entry point.

The banner uses `container px-0 mx-auto` to remain centered like the post-of-the-day banner, with no side padding and the site's existing container maximum width. Mobile cards reserve space for the edge arrows using `px-5`; desktop cards return to `px-lg-3`. Arrow controls are hidden on desktop and omitted when only one item is present.

The only announcement-specific CSS handles layout capabilities absent from the bundled MDB utilities: overlapping mobile grid slides to reserve the tallest item's height, equal desktop grid columns, minimum loading/item height, and long-word wrapping inside flex content. Inactive slides use MDB's `invisible` utility and remain inert. Keep any future custom styles limited to capabilities MDB cannot provide.

Before deploying, spot-check a normal content page at desktop and mobile widths in both themes. Confirm logos load, Arabic text wraps, links work, arrows respond, automatic rotation continues, and the chatbot still opens. The carousel pauses on hover, keyboard focus, and hidden tabs; inactive mobile items are excluded from keyboard navigation. Screenshot artifacts are local-only.
