# -*- coding: utf-8 -*-
"""
preprocessing.py
=================
Replikasi EXACT 6 tahap preprocessing dari notebook skripsi (ALP_v3.ipynb):
  1. Cleansing (regex)
  2. Case folding
  3. Normalisasi kata alay (kamus_alay_ml_lengkap.csv + typo manual)
  4. Tokenizing (NLTK RegexpTokenizer)
  5. Stopword removal (NLTK Indonesia, custom, dgn pengecualian kata sentimen)
  6. Stemming (Sastrawi)

PENTING: urutan & logika tahap ini harus identik dengan notebook,
karena vectorizer (tfidf) di-fit dengan teks hasil pipeline ini.
Kalau ada yang beda sedikit saja, hasil prediksi bisa salah.
"""

import os
import re
import nltk
from nltk.tokenize import RegexpTokenizer
from nltk.corpus import stopwords as nltk_stopwords
from Sastrawi.Stemmer.StemmerFactory import StemmerFactory
import pandas as pd

# ── Setup sekali saat module di-import (bukan tiap request) ──────────
nltk.download('punkt', quiet=True)
nltk.download('stopwords', quiet=True)

BASE_DIR = os.path.dirname(os.path.dirname(os.path.abspath(__file__)))
KAMUS_PATH = os.path.join(BASE_DIR, 'data', 'kamus_alay_ml_lengkap.csv')

tokenizer = RegexpTokenizer(r'\w+')
stemmer = StemmerFactory().create_stemmer()

# ── 1 & 2. Cleansing + Case Folding ───────────────────────────────────
def cleansing(teks: str) -> str:
    teks = str(teks)
    teks = re.sub(r'http\S+|www\S+', ' ', teks)        # hapus URL
    teks = re.sub(r'[^\w\s]', ' ', teks)                # hapus tanda baca & simbol
    teks = re.sub(r'\d+', ' ', teks)                    # hapus angka
    teks = re.sub(r'(.)\1{2,}', r'\1', teks)            # normalisasi huruf berulang
    teks = re.sub(r'[^\x00-\x7F]+', ' ', teks)          # hapus karakter unicode
    teks = re.sub(r'\s+', ' ', teks).strip()            # hapus spasi berlebih
    return teks


def case_folding(teks: str) -> str:
    return re.sub(r'[A-Z]', lambda m: m.group(0).lower(), teks)


# ── 3. Normalisasi kata alay ──────────────────────────────────────────
def _build_kamus_alay():
    kamus_df = pd.read_csv(KAMUS_PATH)
    kamus = dict(zip(kamus_df['kata_alay'].astype(str), kamus_df['kata_baku'].astype(str)))

    typo_baru = {
        'bnayak': 'banyak',
        'bnyak': 'banyak',
        'bagu': 'bagus',
        'baguss': 'bagus',
        'eprnah': 'pernah',
        'lv': 'level',
        'lvl': 'level',
        'pringkat': 'peringkat',
        'mll': 'mobile legends',
        'mle': 'mobile legends',
        'updet': 'update',
    }
    kamus.update(typo_baru)
    return kamus


kamus_sentimen = _build_kamus_alay()
sorted_keys = sorted(kamus_sentimen.keys(), key=len, reverse=True)
pattern_alay = re.compile(r'\b(' + '|'.join(re.escape(k) for k in sorted_keys) + r')\b')


def _ganti_kata(match):
    kata_ditemukan = match.group(0)
    return kamus_sentimen[kata_ditemukan]


def normalisasi_teks(teks: str) -> str:
    if not isinstance(teks, str):
        return ""
    teks = teks.lower()
    return pattern_alay.sub(_ganti_kata, teks)


# ── 4. Tokenizing ──────────────────────────────────────────────────────
def tokenizing(teks: str) -> list:
    return tokenizer.tokenize(teks)


# ── 5. Stopword removal ───────────────────────────────────────────────
def _build_stopwords():
    sw = set(nltk_stopwords.words('indonesian'))

    kata_sentimen_penting = {
        'tidak', 'bukan', 'kurang', 'belum', 'tanpa', 'jangan',
        'luar', 'biasas', 'biasa', 'paling', 'sangat', 'amat', 'lebih'
    }
    sw = sw - kata_sentimen_penting

    kata_negasi = {'tidak', 'bukan', 'kurang', 'belum', 'tanpa', 'tidak-tidak', 'jangan'}
    sw = sw - kata_negasi

    custom_sw = {
        'game', 'ml', 'mobile', 'legends', 'legend', 'moonton', 'bang', 'moba',
        'app', 'aplikasi', 'apk', 'handphone', 'play', 'store', 'google', 'android', 'versi',
        'sih', 'nya', 'tuh', 'nih', 'lah', 'kok', 'loh', 'mah', 'deh', 'ch',
        'wkwk', 'wkwkwk', 'haha', 'hehe', 'hoho', 'ih', 'eh', 'ah', 'oh', 'dan_lain_lain'
    }
    sw.update(custom_sw)
    return sw


stopwords = _build_stopwords()


def hapus_stopword(tokens: list) -> list:
    if not isinstance(tokens, list):
        return []
    return [w for w in tokens if w not in stopwords and len(w) > 1]


# ── 6. Stemming ─────────────────────────────────────────────────────────
def stemming(tokens: list) -> str:
    if not isinstance(tokens, list):
        return ""
    kalimat_gabungan = ' '.join(tokens)
    return stemmer.stem(kalimat_gabungan)


# ── Pipeline lengkap: teks mentah → teks bersih siap di-vectorize ───────
def preprocess_text(teks_mentah: str) -> str:
    """
    Jalankan 6 tahap preprocessing secara berurutan, identik dengan notebook.
    Input : teks ulasan mentah dari user
    Output: teks bersih (sudah di-stem) siap masuk ke tfidf.transform()
    """
    teks = cleansing(teks_mentah)
    teks = case_folding(teks)
    teks = normalisasi_teks(teks)
    tokens = tokenizing(teks)
    tokens = hapus_stopword(tokens)
    teks_bersih = stemming(tokens)
    return teks_bersih


if __name__ == '__main__':
    # Quick test
    contoh = "Gamenya bagusss bangettt!!! tapi sering lag pas rank wkwkwk"
    print("ASLI  :", contoh)
    print("BERSIH:", preprocess_text(contoh))
