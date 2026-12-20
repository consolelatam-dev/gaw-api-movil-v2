<!DOCTYPE html>
<html lang="es">
  <head>
    <meta charset="utf-8">
    <title>Solvencias</title>
    <style type="text/css">
      @page { margin: {{ 8 * $escala }}mm 14mm 8mm 14mm; }
      body { font-family: helvetica; color: #1f2933; }
      .solvencia { width: 100%; border-collapse: collapse; border: 0.4mm solid #9db8c7; }
      .solvencia td { padding: {{ 11 * $escala }}px; vertical-align: top; }
      .solvencia .franja { background-color: #2f75b5; color: #ffffff; font-size: {{ 10 * $escala }}pt; vertical-align: middle; }
      .solvencia .mes { text-align: right; }
      .solvencia .estado { font-size: {{ 24 * $escala }}pt; font-weight: bold; text-align: center; }
      .solvencia .solvente { background-color: #e3f4ea; color: #1b7f4b; }
      .solvencia .no-solvente { background-color: #fbe3df; color: #c0392b; }
      .etiqueta { font-size: {{ 7.5 * $escala }}pt; color: #5f6c7b; }
      .principal { font-size: {{ 12 * $escala }}pt; font-weight: bold; }
      .dato { font-size: {{ 10 * $escala }}pt; }
      .gris { color: #5f6c7b; }
      .espacio { font-size: {{ 5 * $escala }}pt; }
      .corte { height: 5mm; border-bottom: 0.2mm dashed #94a3b8; }
      .despues-del-corte { height: 5mm; }
    </style>
  </head>
  <body>
