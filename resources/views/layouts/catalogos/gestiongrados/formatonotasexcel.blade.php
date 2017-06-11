<style type="text/css">
      table, th, td {
          border: 1px solid #000;
      }
</style>

<table>
	<thead>
		<tr>
         <td width="40"><h2><i>Estudiante</i></h2></td>
         <td width="40"><h2><i>nota1</i></h2></td>
         <td width="40"><h2><i>nota2</i></h2></td>
         <td width="15"><h2><i>nota3</i></h2></td>
         <td width="40"><h2><i>nota4</i></h2></td>
    </tr>
	</thead>
      <tbody>
            <?php $total = 1; ?>
           @foreach($notas as $nota)
				<tr>
					<td width="40"><h3><strong>{{ $nota['nombresestudiante']}}</strong></h3></td>
					<td width="40"><h3><strong>{{ $nota['nota1']}}</strong></h3></td>
					<td width="40"><h3><strong>{{ $nota['nota2']}}</strong></h3></td>
					<td width="40"><h3><strong>{{ $nota['nota3']}}</strong></h3></td>
					<td width="40"><h3><strong>{{ $nota['nota4']}}</strong></h3></td>
				</tr>
				
           @endforeach
      </tbody>
</table>