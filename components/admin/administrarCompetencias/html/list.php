
<br/> 
<div id="main_user"> 

	<?php  foreach($grados as $key=>$value){ 
		$class = ($value['NOMBRENUMERO'] == $grados[$id_grado]['NOMBRENUMERO']) ? 'btn-warning' : 'btn-primary';
	?>   
		<a class="btn <?php echo $class?>" href="<?php echo $formSaraDataList?>&grado=<?php echo $value['ID']?>" class="course-link"><?php echo $value['NOMBRENUMERO']?></a>
	<?php  } ?>	
	
	
	<a class="btn btn-success" href="<?php echo $formSaraDataNew?>" >Crear Competencia</a> 
	<div class="clear"></div>
	
	
	
	<?php 
	$a = 0;
	$upd = 1;
	while(isset($areas[$a][0])){ ?>
	<div class="row-fluid">
		<div class="span12">
			<div class="box box-color box-bordered">
				<div class="box-title">
					<h3>
						AREA: <?php echo $areas[$a]['AREA']?>
					</h3>
				</div>
				<div class="box-content nopadding">
					<table class="table table-nomargin table-bordered">
						<thead>
							<tr class='thefilter'>
								
								<?php if($id_grado != 1) : ?>
									<th class='small-columns' rowspan='2' >ID</th>
									<th class='small-columns' rowspan='2' >P</th>
									<th rowspan='2' >Competencia</th>
									<th colspan='4' >Desempeño</th>
								<?php else: ?>
									<th class='small-columns' >ID</th>
									<th>P</th>
									<th>Competencia</th>
									<th class='small-columns'></th>
								<?php endif; ?>
							</tr>
							<tr>
								<?php if($id_grado != 1) : ?>
									<th>Basico</th>  
									<th>Alto</th>
									<th>Superior</th>
									<th class='small-columns'></th>
								<?php endif; ?>	
							</tr>
						</thead>
						<tbody>
							
							<?php 
							$c=0;
							while(isset($competenciasPorArea[$areas[$a]['ID']][$c][0])){?> 
								<tr class="<?php echo ($competenciasPorArea[$areas[$a]['ID']][$c]['ESTADO'] == 0)?'disabled':''?>" >
									<td class='small-columns' ><?php echo $competenciasPorArea[$areas[$a]['ID']][$c]['IDENTIFICADOR']?></td> 
									<td class='small-columns' ><?php echo $competenciasPorArea[$areas[$a]['ID']][$c]['PERIODO']?></td>
									<td><?php echo $competenciasPorArea[$areas[$a]['ID']][$c]['COMPETENCIA']?></td>
									<?php if($id_grado != 1) : ?>
										<td><?php echo $competenciasPorArea[$areas[$a]['ID']][$c]['BASICO']?></td>
										<td><?php echo $competenciasPorArea[$areas[$a]['ID']][$c]['ALTO']?></td>
										<td><?php echo $competenciasPorArea[$areas[$a]['ID']][$c]['SUPERIOR']?></td> 
									<?php endif; ?>	
									<td class='small-columns'>
										<a style="cursor:pointer" href="<?php echo $formSaraDataEdit."&optionValue=".$competenciasPorArea[$areas[$a]['ID']][$c]['ID']?>" class="btn" rel="tooltip" title="Editar"><i class="icon-edit"></i></a>  
									</td>
								</tr>
							<?php 
							$c++;
							} 
							?>
						</tbody>
						
					</table>
				</div>
			</div>
		</div>
	</div>
	<?php
	$a++;
	} ?>
</div>

