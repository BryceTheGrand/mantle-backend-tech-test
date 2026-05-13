# My Process

## Preamble
For a first experience with PHP, this was a fun challenge. I have done all of the below challenges presented to me via the original README:

### Goals:
1. Re-implement the `SendResult` class which was accidentally deleted. It should hold information about the success/failure and a reference ID. 
2. Fix the dependency injection in `bin/console` to properly wire the `NotificationService` and its channels.
3. Implement the missing parts of the `NotificationService` and the `EmailSendingService`.
4. Create and implement a new `SmsSendingService` channel (the `SMS` type is already defined in `NotificationType`).
5. Implement a robust error-handling strategy, including custom exceptions for cases like unsupported channels or failed sends.
6. Ensure the `EmailSendingService` validates email addresses.
7. Ensure the code is clean, well-documented, and follows best practices.
8. Write a brief README explaining your approach and solution.
9. Bonus: Add unit tests to verify your implementation.

Personally, I would have used Node.js or Python Flask for something like this. I am happy to have taken the time to do this in PHP though, always fun to learn a new language.

## Process to Run and Test
To run from scratch, first clone this repo into your directory. Then you run:

```bash
composer install
```

And to test:

```bash
php bin/console app:send_notification Email recipient@example.com "Hello world"
```
```bash
php bin/console app:send_notification SMS 07123456789 "Hello world"
```

Or proper unit test:

```bash
vendor\bin\phpunit
```

## Unit Test Results
I ran out of time to finish the unit testing, but I have some simple tests for the Email service, SMS service, SendResult data structure test, and the overall notification service. All of them pass, as shown by my most recent execution:

```bash
vendor\bin\phpunit
PHPUnit 12.5.4 by Sebastian Bergmann and contributors.

Runtime:       PHP 8.4.21
Configuration: C:\Users\BryceElvin\Downloads\backend\phpunit.dist.xml

...........                                                       11 / 11 (100%)

Time: 00:00.082, Memory: 14.00 MB

OK (11 tests, 13 assertions)
```

## New Files
So to do the challenge I needed to make some new files which I list below:
  - SMSSendingService.php: literally **no** implementation whatsoever. Created one myself, and built from scratch based on the modifications I made to the email service.
  - SendingException.php: I made this one to satisfy another file's import, and I just used runtime exception which I think is correct for this use case.
  - UnsupportedChannelException.php: Same as the above.
  - SendResult.php: basically just a container for information.

## Architecture
The only real addition to the overall architecture of the application is the introduction of the implied Exception folder in src. It was referenced but never used. The new architecture looks like this:

```text
bin/
| console                           # Stores the definitions for app commands

src/
| Channel/
| | EmailSendingService.php         # Sends emails
| | SMSSendingService.php           # Sends SMS
| | SendingServiceInterface.php     # Interface for all sends
| 
| Exception/                        # The new directory to store exception types
| | SendingException.php            # Extends runtime exception
| | UnsupportedChannelException.php # Also extends runtime exception
| 
| Notification.php                  # Notification data obj
| NotificationInterface.php         # Notification interface
| NotificationService.php           # Routes notifications to the right channel
| NotificationType.php              # Enum of possible notification types
| SendResult.php                    # Just the mentioned success / refID
```

## Changes
Obviously a lot of this stuff was incomplete. I just started by mapping out the methods which were imported/used elsewhere, but I couldn't find an actual use of them. I had to go through and fix all of these of course, and if I wasn't sure I just put it somewhere logical.

The file which required the most change was EmailSendingService.php, and SMSSendingService.php was basically a copy and refactor job. Easy enough. Also had to make a lot of changes to SendNotificationCommand.php because it was just a stub before.