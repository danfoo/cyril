U=$1; OUT=$2
ffmpeg -v error -y -i $U/voix-off.wav -i $U/musique-black-knight-rafael-krux.mp3 -filter_complex "
[0:a]aresample=48000,loudnorm=I=-16:TP=-1.5:LRA=11,asplit=4[v1][v2][v3][v4];
[v1]atrim=0:54.1,asetpts=PTS-STARTPTS[a];
[v2]atrim=54.1:59.95,asetpts=PTS-STARTPTS,adelay=57300:all=1[b];
[v3]atrim=59.95:63.7,asetpts=PTS-STARTPTS,adelay=63400:all=1[c];
[v4]atrim=63.7:70.2,asetpts=PTS-STARTPTS,afade=t=out:st=6.35:d=0.15,adelay=68700:all=1[d];
[a][b][c][d]amix=inputs=4:normalize=0:duration=longest,apad=whole_dur=77,asplit=2[vo][sc];
[1:a]aresample=48000,atrim=0:77,asetpts=PTS-STARTPTS,volume=-9dB,afade=t=in:d=0.8,afade=t=out:st=74.2:d=2.8[mu];
[mu][sc]sidechaincompress=threshold=0.03:ratio=5:attack=40:release=450[duck];
[duck][vo]amix=inputs=2:normalize=0,alimiter=limit=0.89,aformat=channel_layouts=stereo[out]" -map "[out]" -c:a pcm_s16le $OUT
