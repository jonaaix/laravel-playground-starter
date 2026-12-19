---
id: sign-in-and-account
created: 2026-12-07
tags: [authentication, two-factor, account, sessions]
---

# Sign-in and account

## What is it for?

It lets people get into the app safely and look after their own access: their name and
e-mail, their password, a second factor and the devices they are signed in on.

## How does it work?

### Signing in

People sign in with e-mail and password and may ask to be remembered. Repeated failures
are slowed down. A disabled account cannot sign in and gets the same answer as a wrong
password. After signing in, people return to the page they originally asked for. Each
sign-in records when it happened.

### Registration

Anyone can create an account from the sign-in page while public registration is switched
on in the app settings. When it is off, the sign-in page offers no link, the registration
page does not exist, and a form that was already open is refused.

### Forgotten password

From the sign-in page people request a link by e-mail and set a new password through it.

### Two-factor authentication

On the account page people can turn on a second factor: they scan a code with an
authenticator app and confirm it with a 6-digit code. From then on signing in asks for a
code after the password, and from that step they can go back to the sign-in. They receive recovery codes, each usable once, which they can view
again or replace. Turning the second factor on, viewing codes, or turning it off asks for
the password first if it has not been confirmed recently; turning it off is confirmed
explicitly.

People who had set up two-factor before the shell was rebuilt keep it with the same
authenticator entry. Their old recovery codes were replaced by new ones, which they find on
the account page.

### Account page

Reached from the user menu. It holds the profile (name, e-mail), the password change, which
needs the current password, the two-factor section, and the active sessions.

### Active sessions

The account page lists where the person is signed in: browser, system, address and last
activity, with the current device marked. Sessions that have expired are left out. The list opens with the five most recent; "Show all"
reveals the rest. "Sign out other sessions" asks for the password
and then ends every session except the current one. Other people's sessions are never
touched.

## Examples

- Registration is switched off while someone has the registration form open. Submitting it
  creates no account.
- Someone with two-factor enters their password. They are not signed in yet; they are asked
  for a code and can use a recovery code instead.
- Someone enters a wrong password under "Sign out other sessions". Nothing is signed out
  and the field shows the error.
