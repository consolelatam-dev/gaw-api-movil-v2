<!DOCTYPE html>
<html lang="en">
  <head>
    <meta charset="utf-8">
    <title>Reporte consolidado notas {{ Session::get('datosestablecimiento')['piepagina']}} </title>
    <link rel="stylesheet" href="assets/css/pdf/style.css" media="all" />
    <style type="text/css">
      table td{
        padding: 1px;
      }


      body {
        position: relative;
        width: 25cm;  
        height: 29.7cm; 
        margin: 0 auto; 
        color: #001028;
        background: #FFFFFF; 
        font-family: Arial, sans-serif; 
        font-size: 11px; 
        font-family: Arial;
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
      <h1>Reporte Consolidado  {{$nombrereporte}} {{ Session::get('datosestablecimiento')['piepagina']}}</h1>
      <div id="project">
        @include('layouts.reportes.encabezadosreporte')
      </div>
    </header>
    <main>
      <table id="tablaconsolidados">
        <thead>
          <tr>
           <td class="service"></td>
           <td class="desc" colspan="{{$columnamasgrande+2}}"><center><h2><i>Grado</i></h2></center></td>
          </tr>
        </thead>
        <tbody>
        </tbody>
      </table>
