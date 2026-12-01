<br/>
	<form>
		<h3>
			SEDE
			<select name="sede" onchange="this.form.submit()" >
				<?php foreach($sedes as $key=>$value): ?>
					<option <?php echo ( $key == $id_sede)?"selected":""?> value="<?php echo $key; ?>" >
						<?php echo $value['NOMBRE']; ?>
					</option>
				<?php endforeach; ?>
			</select>
			GRADO
			<select name="grado" onchange="this.form.submit()" >
				<?php foreach($grados as $key=>$value): ?>
					<option  <?php echo ( $key == $id_grado )?"selected":""?> value="<?php echo $key; ?>" >
						<?php echo $value['NOMBRE']; ?>
					</option>
				<?php endforeach; ?>
			</select>
		</h3>
		<input type="hidden" name="formSaraData" value="<?php echo $formSaraDataActionList; ?>">
	</form>

    <?php
      $c=0;
      if(count($cursos) > 1) {
        while(isset($cursos[$c][0])){
    ?>
        <a class="btn <?php echo ($cursos[$c]['ID']==$id_curso)?'btn-warning':''?>" href="<?php echo $formSaraDataList."&curso=".$cursos[$c]['ID']?>" ><?php echo $cursos[$c]['NAME']?></a>
    <?php
        $c++;
        }
    }
    ?>


<div class="notas-competencia">

	<div class="box box-color box-bordered">
	<table class="table table-nomargin table-bordered" >
        <tr>
             <?php if( $id_grado == 1 ) {
                        for($p = 1; $p <= 4; $p++) {
             ?>               <td class='hidden-480'  style="width: 100px; text-align:center">
                                 Periodo <?php echo $p?>
                              </td>
            <?php
                        }
                } else {
            ?>
                <td class='hidden-480'  style="width: 150px; text-align:center">
                    <a target="_blank" href="<?php echo $formSaraDataPrintLote; ?>">
                      <img width="20px" src="/theme/admin/img/Test-paper-128.png" >
                      Imprimir Lote
                    </a>
                 </td>
           <?php } ?>
            <!--td style="padding: 0px !important;" >
                <?php echo $estudiantesPorCurso[$e]['CODIGO']; ?>
            </td-->
            <td style="padding: 0px 10px !important;" >
                Nombre
            </td>
        <tr>


		<?php
		$e=0;
		while(isset($estudiantesPorCurso[$e][0])):
	?>
		<tr>
             <?php if( $id_grado == 1 ) {
                        for($p = 1; $p <= 4; $p++) {
             ?>               <td class='hidden-480'  style="width: 100px; text-align:center">
                                 <!--span class="h-icons">
                                   <a href='<?php echo $formSaraDataBoletin?>&estudiante=<?php echo $estudiantesPorCurso[$e]['ID']?>>&periodo=<?php echo $p?>' >
                                     <i class="material-icons md-36">remove_red_eye</i>
                                   <a/>
                               </span-->
                                 <span class="h-icons">
                                   <a target="_blank" href='<?php echo $formSaraDataPrint?>&estudiante=<?php echo $estudiantesPorCurso[$e]['ID']?>&periodo=<?php echo $p?>' >
                                     <i class="material-icons md-36">local_printshop</i>
                                   <a/>
                                 </span>
                              </td>
            <?php
                        }
                } else {
            ?>
                <td class='hidden-480' style="width: 100px; text-align:center">
                    <span class="h-icons">
                      <a href='<?php echo $formSaraDataBoletin?>&estudiante=<?php echo $estudiantesPorCurso[$e]['ID']?>' >
                        <i class="material-icons md-36">remove_red_eye</i>
                      <a/>
                    </span>
                    <span class="h-icons">
                      <a target="_blank" href='<?php echo $formSaraDataPrint?>&estudiante=<?php echo $estudiantesPorCurso[$e]['ID']?>' >
                        <i class="material-icons md-36">local_printshop</i>
                      <a/>
                    </span>
                 </td>
           <?php } ?>
			<!--td style="padding: 0px !important;" >
				<?php echo $estudiantesPorCurso[$e]['CODIGO']; ?>
			</td-->
			<td style="padding: 0px 10px !important;" >
				<?php echo $estudiantesPorCurso[$e]['APELLIDO']; ?>
				<?php echo $estudiantesPorCurso[$e]['APELLIDO2']; ?>
				<?php echo $estudiantesPorCurso[$e]['NOMBRE']; ?>
				<?php echo $estudiantesPorCurso[$e]['NOMBRE2']; ?>
			</td>
		<tr>
	<?php
		$e++;
		endwhile;
	?>
	</table>
	</div>
</div>
