# Changelog

## 1.1.0 (3 January 2027)

The voice is now [Kanti Tiny 1.1.1](https://github.com/kantiai/kanti-tts/blob/main/CHANGELOG.md).

- **Much faster.** In our test on an Apple M4 the voice makes speech 114 times as fast as you hear it. With 1.0.5 it was 31 times. It needs 1.9 MB of memory for that, 0.9 MB more than before.
- The voice has not changed. The 50 reference sentences give the same samples as before.

## 1.0.5 (1 January 2027)

- **One licence for the whole package.** Kanti AI now also offers the copy of the Kanti Tiny engine and voice in this package under the GPL, version 2 or later. Apache-2.0 stays valid beside it.
- **The source of the voice files is here too,** in `source`, with the script that builds them.
- **Without the code from warp-tts.** It is under Apache-2.0, and Drupal.org takes only code under the GPL, version 2 or later. The fast file is now built from our own C code. In our test on a Mac it makes speech 20 times faster than you hear it, about a third of the speed of 1.0.4. It is also smaller: 308 KB instead of 357 KB.
- Every line is read as in 1.0.4, and the sound is the same, sample for sample.

## 1.0.4 (1 January 2027)

The voice is now [Kanti Tiny 1.0.4](https://github.com/kantiai/kanti-tts/blob/main/CHANGELOG.md).

- **Short lines are right again.** The last version read some of them worse than the one before. `10-20kg` is "ten to twenty kilograms", a timer of `45:30` is "forty five thirty", and `the CPU's fan`, `Schedule IV`, "the sensor read 20 degrees" and "live album" sound right.
- **Counts are not fractions.** `Page 1/10` is "one of ten", and `Room 1/8` is "one eight". `5/8 inch` and `3/4in` are read as fractions.
- **Words that look like short forms.** "The answer is no. 3 tries left." keeps its "no", and "Call Max." stays a name.
- The voice has not changed. The 50 reference sentences give the same samples as before.

## 1.0.2 (1 January 2027)

The voice is now [Kanti Tiny 1.0.2](https://github.com/kantiai/kanti-tts/blob/main/CHANGELOG.md).

- **Much faster.** The voice uses the vector instructions of the processor, which today's browsers offer. In our test on a Mac it made speech at least seven times as fast as before. Where a browser does not have them, a second file does the work at about the old speed. It draws on [warp-tts](https://github.com/chuanqisun/warp-tts) by [Chuanqi Sun](https://github.com/chuanqisun).
- **Better reading.** Dates, times with seconds, ratios, fractions, math signs, prices, web and network addresses, units and more accented letters are read better. Prices and negative readings were contributed by [langrenlibai](https://github.com/langrenlibai). Accented letters were reported by [rxolve](https://github.com/rxolve), and network addresses, seconds and device initials by [gtxaspec](https://github.com/gtxaspec).
- The 50 reference sentences give the same samples as before.

## 1.0.1 (31 December 2026)

- First release.
