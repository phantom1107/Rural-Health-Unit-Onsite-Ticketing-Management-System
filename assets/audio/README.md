# Call Notification Audio

## Setup Instructions

1. **Location**: Place your MP3 audio file in this directory (`assets/audio/`)

2. **Filename**: Name your file exactly as:
   ```
   call-notification.mp3
   ```

3. **Audio Recommendations**:
   - Format: MP3 (or WAV, OGG, WEBM)
   - Duration: 2-5 seconds (short notification sound)
   - Volume: Normalized (around -3dB to -6dB for best experience)
   - Sample Rate: 44.1 kHz or 48 kHz

## File Structure

```
RHU SYSTEM/
├── assets/
│   └── audio/
│       └── call-notification.mp3  ← Put your MP3 file here
```

## How It Works

- **Both queue-status.php and dashboard.php** now use this local MP3 file
- **Works offline** - no internet connection required
- **Automatic fallback** - if MP3 fails to play (user gesture required), system plays a beep sound
- **Volume**: Set to 0.8 (80%) by default - you can adjust in the code if needed

## Testing

1. Upload your `call-notification.mp3` file to `assets/audio/`
2. Visit the dashboard and call a patient
3. You should hear your custom notification sound

## Troubleshooting

- **Sound not playing?** Check browser console for errors. Some browsers require user interaction before audio can play.
- **File not found?** Verify the filename is exactly `call-notification.mp3` (case-sensitive on some servers)
- **Convert existing audio?** Use FFmpeg or online converters to convert your downloaded video to MP3:
  ```bash
  ffmpeg -i your-video.mp4 -q:a 0 -map a call-notification.mp3
  ```
