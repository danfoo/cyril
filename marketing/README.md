# Vidéo de présentation – Wedding RSVP Pass

- `wedding-rsvp-pass-presentation.mp4` : vidéo 16:9 en 1920×1080, 30 i/s, 1 min 16, avec musique. Pour YouTube, un site ou une présentation.
- `wedding-rsvp-pass-reel-9x16.mp4` : la même vidéo au format vertical Reel, en 1080×1920. Pour Instagram, TikTok, Facebook et le statut WhatsApp.
- `miniature.jpg` / `miniature-reel.jpg` : images de couverture.
- `voix-off.md` : texte de la voix off, minuté scène par scène, avec les conseils d'enregistrement.
- `voix-off.srt` : sous-titres minutés, à importer dans CapCut, YouTube, Instagram ou Facebook.
- `musique-seule.wav` : la musique seule, pour la mixer sous la voix.

La musique a été synthétisée pour la vidéo (`source/music.py`) : elle est libre de droits.

Les écrans viennent de l'application réelle, avec un mariage fictif (Inès & Karim, Château des Lys).

## Modifier et régénérer

1. Modifiez les textes dans `source/video.html`. Le nom commercial apparaît en 2 endroits (`Wedding RSVP Pass`). Le bouton final est `Demandez votre démo` : vous pouvez y mettre votre site ou votre numéro.
2. Régénérez la vidéo (Node.js + Playwright + ffmpeg) :

```bash
cd marketing/source
node render.js "$PWD" 0 25.3 part1.mp4
node render.js "$PWD" 25.3 50.5 part2.mp4
node render.js "$PWD" 50.5 75.7 part3.mp4
python3 music.py music.wav 75.7
printf "file 'part1.mp4'\nfile 'part2.mp4'\nfile 'part3.mp4'\n" > list.txt
ffmpeg -f concat -safe 0 -i list.txt -i music.wav -c:v copy -c:a aac -b:a 192k -shortest final.mp4
```

Version verticale : `python3 make_reel.py` régénère `video-reel.html` à partir de `video.html`. Lancez ensuite les mêmes commandes `render.js` en ajoutant `video-reel.html 1080 1920` à la fin.

Animation réalisée avec GSAP (licence « Standard no-charge » de GreenSock).
