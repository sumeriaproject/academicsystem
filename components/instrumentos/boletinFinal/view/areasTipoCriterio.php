<?php
    $a=0;
    while(isset($areas[$a][0])):
    ?>
<v-card
 class="ma-4"
>
  <v-card-title class="amber accent-1" >AREA: <?php echo $areas[$a]['AREA']?></v-card-title>
  <v-simple-table>
    <template v-slot:default>
      <thead>
        <tr>
          <th class="text-left">Competencia</th>
          <th class="text-left">(D)</th>
          <th class="text-left">(V)</th>
        </tr>
      </thead>
      <tbody>

        <?php
        $c=0;
        while(isset($competenciasPorArea[$areas[$a]['ID']][$c][0])): ?>
            <tr>
              <td><?php echo $competenciasPorArea[$areas[$a]['ID']][$c]['COMPETENCIA']; ?></td>
              <td><?php echo isset($notaEstudiante[$competenciasPorArea[$areas[$a]['ID']][$c]['ID']]["DESEMPENIO"])?$notaEstudiante[$competenciasPorArea[$areas[$a]['ID']][$c]['ID']]["DESEMPENIO"]:''; ?></td>
              <td><?php echo isset($notaEstudiante[$competenciasPorArea[$areas[$a]['ID']][$c]['ID']]["NOTA_FINAL"])?$notaEstudiante[$competenciasPorArea[$areas[$a]['ID']][$c]['ID']]["NOTA_FINAL"]:''; ?></td>
            </tr>
        <?php
        $c++;
        endwhile;
        ?>

      </tbody>
    </template>
 </v-simple-table>
</v-card>
<?php
$a++;
endwhile;
?>
