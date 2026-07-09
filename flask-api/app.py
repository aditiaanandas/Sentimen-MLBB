# -*- coding: utf-8 -*-
"""
app.py
======
Flask API untuk prediksi sentimen ulasan Mobile Legends.
Endpoint utama: POST /predict

Cara jalankan:
    pip install -r requirements.txt
    python app.py
Server jalan di http://localhost:5000
"""

from flask import Flask, request, jsonify
import pickle
import os

from utils.preprocessing import preprocess_text

app = Flask(__name__)

BASE_DIR = os.path.dirname(os.path.abspath(__file__))
MODELS_DIR = os.path.join(BASE_DIR, 'models')

# ── Load model & vectorizer SEKALI saat server start ──────────────────
# (jangan load di dalam fungsi predict, supaya tidak lambat tiap request)
with open(os.path.join(MODELS_DIR, 'model_rf.pkl'), 'rb') as f:
    model_rf = pickle.load(f)

with open(os.path.join(MODELS_DIR, 'model_knn.pkl'), 'rb') as f:
    model_knn = pickle.load(f)

with open(os.path.join(MODELS_DIR, 'vectorizer.pkl'), 'rb') as f:
    vectorizer = pickle.load(f)

print("Model RF, KNN, dan vectorizer berhasil di-load.")


@app.route('/predict', methods=['POST'])
def predict():
    """
    Request body (JSON):
        { "teks": "game ini bagus banget", "algoritma": "rf" }
        algoritma: "rf" atau "knn"

    Response (JSON):
        { "hasil": "positif", "confidence": 0.92, "teks_bersih": "game bagus" }
    """
    data = request.get_json(silent=True)

    if not data or 'teks' not in data or 'algoritma' not in data:
        return jsonify({
            'error': 'Field "teks" dan "algoritma" wajib diisi.'
        }), 400

    teks_asli = data['teks']
    algoritma = data['algoritma'].lower()

    if algoritma not in ('rf', 'knn'):
        return jsonify({
            'error': 'Field "algoritma" harus "rf" atau "knn".'
        }), 400

    if not isinstance(teks_asli, str) or teks_asli.strip() == '':
        return jsonify({
            'error': 'Field "teks" tidak boleh kosong.'
        }), 400

    # ── Preprocessing (sama persis dengan notebook) ──────────────────
    teks_bersih = preprocess_text(teks_asli)

    if teks_bersih.strip() == '':
        return jsonify({
            'error': 'Teks setelah preprocessing menjadi kosong (kemungkinan hanya berisi stopword/simbol).'
        }), 422

    # ── Vectorize ──────────────────────────────────────────────────────
    teks_tfidf = vectorizer.transform([teks_bersih])

    # ── Pilih model & prediksi ───────────────────────────────────────
    model = model_rf if algoritma == 'rf' else model_knn
    hasil = model.predict(teks_tfidf)[0]

    # ── Confidence (probabilitas) ────────────────────────────────────
    confidence = None
    if hasattr(model, 'predict_proba'):
        proba = model.predict_proba(teks_tfidf)[0]
        kelas = list(model.classes_)
        confidence = float(proba[kelas.index(hasil)])

    return jsonify({
        'hasil': hasil,
        'confidence': confidence,
        'teks_bersih': teks_bersih,
    })


@app.route('/health', methods=['GET'])
def health():
    """Endpoint sederhana untuk cek apakah API hidup."""
    return jsonify({'status': 'ok'})


if __name__ == '__main__':
    app.run(host='0.0.0.0', port=5000, debug=True)
