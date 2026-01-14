# Switch Email Driver to Log for Testing

## Quick Setup

To use the log mail driver instead of Resend, update your `.env` file:

### Change This Line:
```env
MAIL_MAILER=resend
```

### To This:
```env
MAIL_MAILER=log
```

## What This Does

- **All emails will be written to**: `storage/logs/laravel.log`
- **No actual emails sent**: Perfect for testing without API costs
- **Full email content logged**: You can see exactly what would be sent
- **No API key needed**: Remove or comment out `RESEND_API_KEY`

## How to View Email Logs

### Option 1: Tail the Log File
```bash
# Watch emails in real-time
tail -f storage/logs/laravel.log

# On Windows PowerShell
Get-Content storage/logs/laravel.log -Wait -Tail 50
```

### Option 2: Open Log File
Open `storage/logs/laravel.log` in your text editor and search for "Mail" or "SendQueuedMailable"

## Testing the Email System

1. **Update `.env`**:
   ```env
   MAIL_MAILER=log
   MAIL_FROM_ADDRESS=noreply@example.com
   MAIL_FROM_NAME="${APP_NAME}"
   ```

2. **Clear config cache**:
   ```bash
   php artisan config:clear
   ```

3. **Restart queue worker**:
   ```bash
   # Stop current worker (Ctrl+C)
   # Start new worker
   php artisan queue:work
   ```

4. **Test an email**:
   - Approve an office as admin
   - Create a new booking
   - Check `storage/logs/laravel.log` for the email content

## Example Log Output

When an email is sent, you'll see something like this in the log:

```
[2026-01-14 03:09:31] local.DEBUG: Mail: Your Office Registration Has Been Approved
To: office@example.com
From: noreply@example.com
Subject: Your Office Registration Has Been Approved
Body: [HTML content of the email]
```

## Switch Back to Resend Later

When ready to send real emails:

1. Change `.env` back to:
   ```env
   MAIL_MAILER=resend
   RESEND_API_KEY=your_api_key_here
   ```

2. Clear config:
   ```bash
   php artisan config:clear
   ```

3. Restart queue worker

## Benefits of Log Driver for Testing

✅ **No costs** - No API calls to Resend  
✅ **Fast testing** - Instant feedback in logs  
✅ **Full visibility** - See exact email content  
✅ **No setup** - Works out of the box  
✅ **Safe** - Won't accidentally send emails to real users

---

**Current Status**: Ready to switch to log driver  
**Action Required**: Update `MAIL_MAILER=log` in `.env` file
