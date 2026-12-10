# Time Capsule !!

![Image of it Running](timeCapsule.webp)

Send a **digital time capsule** to your future self !! Add **text** to the capsule, then seal it away for a set duration *(no peeking)*. At the end of the set duration, the caplsule will be **unlocked**.

I made this to learn PHP, I've made webapp projects in Python (Flask) and JavaScript (nodeJs) before, and this is another language that im making a webapp in.

## What's Coming?

- **Attachments** for the capsules
- **Invite other people** to join the capsule
- **Emails reminding you** of the capsule being unlocked

#### [Try it here !!](https://capsule.error-code-lookup-server.hackclub.app/)
(Test account: Username - "example@email.com" Password - "Password")

## Technical Details

### Backend

This web application runs on PHP using Laravel.
Uses Breeze(?) to authenticate users. This allows for an easy and clean login experience whilst being more secure than anything I could make.

### Database

The database for this webapp is PostgreSQL. I used this because I know how to use it and have been told that it's good. QwQ
The database schema is setup using Laravel to allow for far easier testing and updating.