# Vidéo de présentation – Wedding RSVP Pass

- `wedding-rsvp-pass-presentation.mp4` : vidéo 16:9 en 1920×1080, 30 i/s, 1 min 17, avec la voix off et la musique. Pour YouTube, un site ou une présentation.
- `wedding-rsvp-pass-reel-9x16.mp4` : la même vidéo au format vertical Reel, en 1080×1920. Pour Instagram, TikTok, Facebook et le statut WhatsApp.
- `miniature.jpg` / `miniature-reel.jpg` : images de couverture.
- `voix-off.md` : texte de la voix off, minuté scène par scène, avec les conseils d'enregistrement.
- `voix-off.srt` : sous-titres minutés, à importer dans CapCut, YouTube, Instagram ou Facebook.
- `musique-seule.wav` : l'ancienne musique synthétisée (`source/music.py`), libre de droits, si vous voulez une version sans voix.

## Bande-son

La voix off (`source/audio/voix-off.wav`) est découpée en 4 blocs calés sur les scènes, et la musique « Black Knight » de Rafael Krux (`source/audio/`) passe dessous. Elle baisse automatiquement quand la voix parle (ducking). Le script est `source/mix.sh`.

Pensez à vérifier la licence de la musique. Les titres de Rafael Krux sont en général gratuits avec mention de l'auteur, par exemple dans la description de la publication : « Musique : Black Knight – Rafael Krux ».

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
bash mix.sh audio mix.wav
ffmpeg -f concat -safe 0 -i list.txt -i mix.wav -map 0:v -map 1:a -vf "tpad=stop_mode=clone:stop_duration=1.3" -c:v libx264 -crf 17 -pix_fmt yuv420p -c:a aac -b:a 192k -t 77 final.mp4
```

Version verticale : `python3 make_reel.py` régénère `video-reel.html` à partir de `video.html`. Lancez ensuite les mêmes commandes `render.js` en ajoutant `video-reel.html 1080 1920` à la fin.

Animation réalisée avec GSAP (licence « Standard no-charge » de GreenSock).

## Plaquette tarifaire

Dossier `plaquette/` :
- `wedding-rsvp-pass-plaquette-tarifaire.pdf` : la plaquette en A4, 5 pages, à imprimer ou à envoyer.
- `plaquette-page-1.png` à `plaquette-page-5.png` : chaque page en image, à envoyer par WhatsApp ou à publier.
- `plaquette.html` : la source. Les prix, les textes et vos coordonnées (page 5, bloc « Parlons de votre mariage ») se modifient directement dedans. Pour regénérer le PDF et les images : `node render.js`.
