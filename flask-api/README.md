# Flask API — Analisis Sentimen Mobile Legends

## Cara Pakai

1. **Export model dari Colab dulu**
   Jalankan kode di `export_model_colab.py` di akhir notebook skripsimu.
   Hasilnya 3 file: `model_rf.pkl`, `model_knn.pkl`, `vectorizer.pkl`

2. **Letakkan 3 file .pkl tadi** ke folder `models/` di sini:
   ```
   flask-api/
   ├── models/
   │   ├── model_rf.pkl       ← letakkan di sini
   │   ├── model_knn.pkl      ← letakkan di sini
   │   └── vectorizer.pkl     ← letakkan di sini
   ```

3. **Install dependency**
   ```
   cd flask-api
   pip install -r requirements.txt
   ```

4. **Jalankan server**
   ```
   python app.py
   ```
   Server jalan di `http://localhost:5000`

5. **Test pakai curl/Postman**
   ```
   curl -X POST http://localhost:5000/predict \
     -H "Content-Type: application/json" \
     -d "{\"teks\": \"game ini bagus banget tapi sering lag\", \"algoritma\": \"rf\"}"
   ```

## Struktur Folder
```
flask-api/
├── app.py                          # Entry point Flask, endpoint /predict
├── requirements.txt
├── data/
│   └── kamus_alay_ml_lengkap.csv   # Kamus normalisasi kata alay
├── models/
│   ├── model_rf.pkl                # (kamu export dari Colab)
│   ├── model_knn.pkl               # (kamu export dari Colab)
│   └── vectorizer.pkl              # (kamu export dari Colab)
└── utils/
    └── preprocessing.py            # Replikasi 6 tahap preprocessing notebook
```

## Catatan Penting
- `preprocessing.py` mereplikasi EXACT pipeline dari notebook (cleansing → case folding →
  normalisasi alay → tokenizing → stopword removal → stemming Sastrawi).
  Jangan diubah urutannya, karena vectorizer di-fit dengan teks hasil pipeline ini.
- Kalau notebook kamu di masa depan diubah preprocessing-nya, `preprocessing.py` ini
  juga WAJIB diupdate biar tetap sinkron.
