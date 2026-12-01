# Royalty-free background music, synthesized (romantic I–vi–IV–V progression).
import numpy as np, wave, sys
SR = 44100
DUR = float(sys.argv[2]) if len(sys.argv) > 2 else 76.0
N = int(SR * DUR)
out = np.zeros((N, 2), dtype=np.float64)
BPM = 76.0
beat = 60.0 / BPM
bar = beat * 4

def note(f):
    return 440.0 * 2 ** ((f - 69) / 12.0)

def add(sig, start, pan=0.0, gain=1.0):
    i = int(start * SR)
    if i >= N:
        return
    sig = sig[: N - i] * gain
    l = np.sqrt(0.5 * (1 - pan)); r = np.sqrt(0.5 * (1 + pan))
    out[i:i + len(sig), 0] += sig * l
    out[i:i + len(sig), 1] += sig * r

def piano(freq, length=2.8):
    t = np.arange(int(SR * length)) / SR
    env = np.exp(-t * 2.2) * (1 - np.exp(-t * 300))
    s = (np.sin(2 * np.pi * freq * t) + 0.45 * np.sin(2 * np.pi * 2 * freq * t) * np.exp(-t * 3)
         + 0.18 * np.sin(2 * np.pi * 3 * freq * t) * np.exp(-t * 5) + 0.06 * np.sin(2 * np.pi * 4.01 * freq * t) * np.exp(-t * 7))
    return s * env

def pad(freqs, length):
    t = np.arange(int(SR * length)) / SR
    att = np.minimum(1, t / 1.2); rel = np.minimum(1, (length - t) / 1.2)
    s = sum(np.sin(2 * np.pi * f * t + 0.3 * np.sin(2 * np.pi * 0.2 * t)) + 0.5 * np.sin(2 * np.pi * f * 1.003 * t) for f in freqs)
    return s * att * rel / len(freqs)

def bell(freq, length=4.0):
    t = np.arange(int(SR * length)) / SR
    env = np.exp(-t * 1.3)
    return (np.sin(2 * np.pi * freq * t) + 0.6 * np.sin(2 * np.pi * freq * 2.76 * t) * np.exp(-t * 2) + 0.3 * np.sin(2 * np.pi * freq * 5.4 * t) * np.exp(-t * 4)) * env

# C major: Cmaj7 – Am7 – Fmaj7 – G(sus)
chords = [
    (48, [60, 64, 67, 71]),
    (45, [57, 60, 64, 67]),
    (41, [57, 60, 65, 69]),
    (43, [59, 62, 67, 74]),
]
t = 0.0; k = 0
while t < DUR:
    root, notes = chords[k % 4]
    full = t >= 13.0           # arrangement starts with the product reveal
    night = 49.0 <= t < 57.0   # wedding day: softer, more airy
    add(pad([note(n) for n in notes], bar + 1.0), t, 0.0, 0.10 if full else 0.13)
    if full:
        add(piano(note(root), 3.5), t, -0.1, 0.22)
        add(piano(note(root + 12), 3.0), t + beat * 2, -0.1, 0.12)
        pattern = [0, 2, 1, 3, 2, 1, 3, 2]
        for j, p_ in enumerate(pattern):
            f = note(notes[p_] + 12)
            add(piano(f, 2.4), t + j * beat / 2, 0.35 if j % 2 else -0.35, 0.10 if night else 0.13)
        if k % 2 == 0 and not night:
            mel = [76, 74, 72, 71][k // 2 % 4]
            add(piano(note(mel + 12), 3.0), t + beat * 3, 0.0, 0.06)
    else:
        if k % 1 == 0:
            add(bell(note(notes[3] + 12)), t + beat, 0.2, 0.05)
    t += bar; k += 1

# Accents on key moments.
for at in [13.4, 19.2, 27.4, 35.2, 42.2, 49.3, 57.2, 63.2, 69.4]:
    add(bell(note(84), 3.0), at, 0.0, 0.06)

# Simple stereo reverb (feedback delays).
for d, g in [(0.113, 0.32), (0.171, 0.28), (0.241, 0.22), (0.337, 0.16)]:
    n = int(d * SR)
    for ch, shift in ((0, 0), (1, int(0.013 * SR))):
        tmp = np.zeros(N); tmp[n + shift:] = out[: N - n - shift, 1 - ch] * g
        out[:, ch] += tmp
# Fade in / out, normalize.
fade_in = int(1.5 * SR); fade_out = int(4.0 * SR)
out[:fade_in] *= np.linspace(0, 1, fade_in)[:, None]
out[-fade_out:] *= np.linspace(1, 0, fade_out)[:, None]
out /= np.max(np.abs(out)) / 0.85
pcm = (out * 32767).astype(np.int16)
with wave.open(sys.argv[1], 'wb') as w:
    w.setnchannels(2); w.setsampwidth(2); w.setframerate(SR); w.writeframes(pcm.tobytes())
print('ok', DUR)
