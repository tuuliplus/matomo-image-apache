; <?php exit; ?> DO NOT REMOVE THIS LINE
; The first line prevents accidental PHP execution from disclosing the remaining INI.
; Mount this file's parent directory; a file-only bind mount can retain a replaced inode.

; Apply these common defaults before Matomo's persistent, installation-specific settings.
[General]
; Replace application code through image updates, not the web-based code downloader.
enable_auto_update = 0
; Use the scheduled archive service instead of browser-triggered archiving.
enable_browser_archiving_triggering = 0

; Queue settings for the QueuedTracking plugin in the Compose example's plugins folder, which its
; queue-worker activates.
; Settings here are fixed and hidden from the plugin's settings page; other settings stay editable there.
[QueuedTracking]
; Queue tracking requests in Redis; the queue-worker service writes them to the database.
queueEnabled = 1
; Use the Compose example's redis service.
redisHost = "redis"
; Leave queue processing to the queue-worker service so tracking requests return without extra work.
processDuringTrackingRequest = 0
