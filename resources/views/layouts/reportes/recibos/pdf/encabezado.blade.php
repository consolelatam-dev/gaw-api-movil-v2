<!DOCTYPE html>
<html lang="en">
  <head>
    <meta charset="utf-8">
    <title>cobros-report-{{ date('d-m-Y')}} </title>
    <link rel="stylesheet" href="assets/css/pdf/style.css" media="all" />
    <style type="text/css">
      body {
        font-size: 11px;
      }
      table {
        margin-bottom: 0;
      }
      table th,
      table td {
        padding: 4px;
        white-space: normal;
      }
      table th {
        font-weight: bold;
        text-align: right;
      }
      table th.service,
      table th.desc,
      table td.service,
      table td.desc {
        text-align: left;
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
      <h1>Reporte de recibos {{ Session::get('datosestablecimiento')['piepagina']}} </h1>
      <div id="project">
        @include('layouts.reportes.encabezadosreporte')
        <div><span>Fecha</span> {{ $records['date_request'] }}</div>
        <div><span>Generado por</span> {{ $records['user_request'] }}</div>
        <div><span>Cobros</span> {{ $records['count_receipt'] }}</div>
        <div><span>Total</span> <strong>{{ $records['total'] }}</strong></div>
      </div>
    </header>
