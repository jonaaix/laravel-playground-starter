---
id: notification-centre
created: 2026-12-07
tags: [notifications, shell]
---

# Notification centre

## What is it for?

It tells a signed-in person what happened while they were not looking, in one place they
can always reach, and takes them to what the message is about.

## How does it work?

The bell in the toolbar shows how many notifications are unread. Opening it lists the
newest notifications of the signed-in person, unread ones tinted, each with an icon, a
title, an optional second line and how long ago it arrived.

While the app is open, a new notification raises the count at once, without a page
change, and appears in the list if it is open. Where no live connection is available the
count is current after the next page change.

Clicking a notification marks it as read and, if it carries a link, opens that page.
"Mark all as read" clears the count at once. People only ever see and change their own
notifications.

A notification is anything the app sends to a person through the database channel. It
carries a title, and may carry a second line, an icon and a link. A link must point into
the app; a link that leads elsewhere is dropped. An unknown icon falls back to the bell.

### What the app sends

- **New user registered** — to every active account except the new person, with a link to
  that person in the user list.
- **Backup failed** — to every active account, with a link to the log viewer. The error
  text itself stays in the log, because it can contain credentials.
- **New sign-in to your account** — to the person themselves, when the sign-in comes from a
  device that has not signed in to that account before, naming browser, system and address.
  The first sign-in right after registering does not count.

## Examples

- Three notifications arrive, one is opened. The bell shows 2.
- A notification carries a link to another website. It is listed without a link.
- Someone signs in on their usual laptop every morning: no notification. They sign in once
  from a hotel computer: one notification.
