<!DOCTYPE html>
<html lang="en">
  <head>
    <meta charset="utf-8">
    <title>Reporte de inscripciones {{ Session::get('datosestablecimiento')['piepagina']}}</title>
    <link rel="stylesheet" href="assets/css/pdf/style.css" media="all" />
    <style type="text/css">
      body {
        width: 25cm;
        font-size: 11px;
      }
      table th,
      table td {
        padding: 4px;
        text-align: left;
        white-space: normal;
      }
      table th {
        font-weight: bold;
      }
    </style>
  </head>
  <body>
    <header class="clearfix">
      <div id="logo">
        @if(!empty(Session::get('datosestablecimiento')['logo']))
        <img src="{{Session::get('datosestablecimiento')['logo']}}">
        @endif
      </div>
      <h1>Reporte de inscripciones {{ Session::get('datosestablecimiento')['piepagina']}} </h1>
      <div id="project">
        @include('layouts.reportes.encabezadosreporte')
        <div><span>Fecha</span>{{ date('d - m - Y')}}</div>
      </div>
    </header>
