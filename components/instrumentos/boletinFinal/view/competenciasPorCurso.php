<v-card>
    <v-card-title>
        <?php echo $estudianteByID[0]['APELLIDO']; ?>
        <?php echo $estudianteByID[0]['APELLIDO2']; ?>
        <?php echo $estudianteByID[0]['NOMBRE']; ?>
        <?php echo $estudianteByID[0]['NOMBRE2']; ?>
    </v-card-title>
    <v-subheader>
        SEDE: <?php echo $sedeByID['NOMBRE']; ?>
        GRADO: <?php  echo $cursoByID['NOMBRE']; ?>
    </v-subheader>

    <?php
		foreach ($areasPorTipo as $tipo => $areas) {
			if($tipo == 'CRITERIOS') {
				include_once($this->ruta."/view/areasTipoCriterio.php");
			}else if ($tipo == 'CUALITATIVA') {
				include_once($this->ruta."/view/areasTipoCualitativa.php");
			}
		}
	?>

</v-card>






</div>
