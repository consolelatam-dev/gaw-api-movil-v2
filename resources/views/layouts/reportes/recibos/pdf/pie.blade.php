    <table>
      <tbody>
        <tr>
          <td class="grand total" width="80%">TOTAL</td>
          <td class="grand total" width="20%">{{ $records['total'] }}</td>
        </tr>
      </tbody>
    </table>
    <footer>
     Reporte de recibos generado desde {{ Session::get('datosestablecimiento')['piepagina']}}
    </footer>
  </body>
</html>
