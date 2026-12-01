<!doctype html>
<html>
<head>
	<meta charset="utf-8">
	<meta name="viewport" content="width=device-width, initial-scale=1.0, maximum-scale=1.0, user-scalable=no" />
	<!-- Apple devices fullscreen -->
	<meta name="apple-mobile-web-app-capable" content="yes" />
	<!-- Apple devices fullscreen -->
	<meta names="apple-mobile-web-app-status-bar-style" content="black-translucent" />

	<title>Sistema Academico</title>

	<!-- Bootstrap -->
	<link rel="stylesheet" href="<?php echo $rutaTema?>/css/bootstrap.min.css">
	<!-- Bootstrap responsive -->
	<link rel="stylesheet" href="<?php echo $rutaTema?>/css/bootstrap-responsive.min.css">
	<!-- jQuery UI -->
	<link rel="stylesheet" href="<?php echo $rutaTema?>/css/plugins/jquery-ui/smoothness/jquery-ui.css">
	<link rel="stylesheet" href="<?php echo $rutaTema?>/css/plugins/jquery-ui/smoothness/jquery.ui.theme.css">
	<!-- PageGuide -->
	<link rel="stylesheet" href="<?php echo $rutaTema?>/css/plugins/pageguide/pageguide.css">
	<!-- Fullcalendar -->
	<link rel="stylesheet" href="<?php echo $rutaTema?>/css/plugins/fullcalendar/fullcalendar.css">
	<link rel="stylesheet" href="<?php echo $rutaTema?>/css/plugins/fullcalendar/fullcalendar.print.css" media="print">
	<!-- chosen -->
	<link rel="stylesheet" href="<?php echo $rutaTema?>/css/plugins/chosen/chosen.css">
	<!-- select2 -->
	<link rel="stylesheet" href="<?php echo $rutaTema?>/css/plugins/select2/select2.css">
	<!-- icheck -->
	<link rel="stylesheet" href="<?php echo $rutaTema?>/css/plugins/icheck/all.css">
	<!-- Theme CSS -->
	<link rel="stylesheet" href="<?php echo $rutaTema?>/css/style.css">
	<!-- Color CSS -->
	<link rel="stylesheet" href="<?php echo $rutaTema?>/css/themes.css">
	<link rel="stylesheet" href="<?php echo $rutaTema?>/css/cerural-skin.css?v=<?php echo filemtime(rtrim($this->context->getVariable("raizDocumento"), "/")."/theme/admin/css/cerural-skin.css")?>">

	<!-- multi select -->
	<link rel="stylesheet" href="<?php echo $rutaTema?>/css/plugins/multiselect/multi-select.css">
    <link href="https://fonts.googleapis.com/icon?family=Material+Icons"
      rel="stylesheet">


	<!-- jQuery -->

	<!-- Nice Scroll -->
	<script src="<?php echo $rutaTema?>/js/plugins/nicescroll/jquery.nicescroll.min.js"></script>
	<!-- jQuery UI -->
	<script src="<?php echo $rutaTema?>/js/plugins/jquery-ui/jquery.ui.core.min.js"></script>
	<script src="<?php echo $rutaTema?>/js/plugins/jquery-ui/jquery.ui.widget.min.js"></script>
	<script src="<?php echo $rutaTema?>/js/plugins/jquery-ui/jquery.ui.mouse.min.js"></script>
	<script src="<?php echo $rutaTema?>/js/plugins/jquery-ui/jquery.ui.draggable.min.js"></script>
	<script src="<?php echo $rutaTema?>/js/plugins/jquery-ui/jquery.ui.resizable.min.js"></script>
	<script src="<?php echo $rutaTema?>/js/plugins/jquery-ui/jquery.ui.sortable.min.js"></script>
	<!-- Touch enable for jquery UI -->
	<script src="<?php echo $rutaTema?>/js/plugins/touch-punch/jquery.touch-punch.min.js"></script>
	<!-- slimScroll -->
	<script src="<?php echo $rutaTema?>/js/plugins/slimscroll/jquery.slimscroll.min.js"></script>
	<!-- Bootstrap -->
	<script src="<?php echo $rutaTema?>/js/bootstrap.min.js"></script>
	<!-- vmap -->
	<script src="<?php echo $rutaTema?>/js/plugins/vmap/jquery.vmap.min.js"></script>
	<script src="<?php echo $rutaTema?>/js/plugins/vmap/jquery.vmap.world.js"></script>
	<script src="<?php echo $rutaTema?>/js/plugins/vmap/jquery.vmap.sampledata.js"></script>
	<!-- Bootbox -->
	<script src="<?php echo $rutaTema?>/js/plugins/bootbox/jquery.bootbox.js"></script>
	<!-- Flot -->
	<script src="<?php echo $rutaTema?>/js/plugins/flot/jquery.flot.min.js"></script>
	<script src="<?php echo $rutaTema?>/js/plugins/flot/jquery.flot.bar.order.min.js"></script>
	<script src="<?php echo $rutaTema?>/js/plugins/flot/jquery.flot.pie.min.js"></script>
	<script src="<?php echo $rutaTema?>/js/plugins/flot/jquery.flot.resize.min.js"></script>
	<!-- imagesLoaded -->
	<script src="<?php echo $rutaTema?>/js/plugins/imagesLoaded/jquery.imagesloaded.min.js"></script>
	<!-- PageGuide -->
	<script src="<?php echo $rutaTema?>/js/plugins/pageguide/jquery.pageguide.js"></script>
	<!-- FullCalendar -->
	<script src="<?php echo $rutaTema?>/js/plugins/fullcalendar/fullcalendar.min.js"></script>
	<!-- Chosen -->
	<script src="<?php echo $rutaTema?>/js/plugins/chosen/chosen.jquery.min.js"></script>
	<!-- select2 -->
	<script src="<?php echo $rutaTema?>/js/plugins/select2/select2.min.js"></script>
	<!-- icheck -->
	<script src="<?php echo $rutaTema?>/js/plugins/icheck/jquery.icheck.min.js"></script>

	<script src="https://ajax.aspnetcdn.com/ajax/jquery.validate/1.11.1/jquery.validate.min.js"></script>

	<!-- Theme framework -->
	<script src="<?php echo $rutaTema?>/js/eakroko.min.js"></script>
	<!-- Theme scripts -->
	<script src="<?php echo $rutaTema?>/js/application.min.js"></script>
	<!-- Just for demonstration -->
	<script src="<?php echo $rutaTema?>/js/demonstration.min.js"></script>

	<script src="<?php echo $rutaTema?>/js/plugins/datatable/jquery.dataTables.min.js"></script>
	<script src="<?php echo $rutaTema?>/js/plugins/datatable/TableTools.min.js"></script>
	<script src="<?php echo $rutaTema?>/js/plugins/datatable/ColReorderWithResize.js"></script>
	<script src="<?php echo $rutaTema?>/js/plugins/datatable/ColVis.min.js"></script>
	<script src="<?php echo $rutaTema?>/js/plugins/datatable/jquery.dataTables.columnFilter.js"></script>
	<script src="<?php echo $rutaTema?>/js/plugins/datatable/jquery.dataTables.grouping.js"></script>
	<script src="<?php echo $rutaTema?>/js/plugins/datatable/jquery.dataTables.min.js"></script>
	<script src="<?php echo $rutaTema?>/js/plugins/select2/select2.min.js"></script>
	<script src="<?php echo $rutaTema?>/js/plugins/multiselect/jquery.multi-select.js"></script>



	<!--[if lte IE 9]>
		<script src="<?php echo $rutaTema?>/js/plugins/placeholder/jquery.placeholder.min.js"></script>
		<script>
			$(document).ready(function() {
				$('input, textarea').placeholder();
			});
		</script>
	<![endif]-->

	<!-- Favicon -->
	<link rel="shortcut icon" href="<?php echo $rutaTema?>/img/favicon.ico" />
	<!-- Apple devices Homescreen icon -->
	<link rel="apple-touch-icon-precomposed" href="<?php echo $rutaTema?>/img/apple-touch-icon-precomposed.png" />

</head>

<body>
	<?php
		$inicio = rtrim($this->context->getVariable("host").$this->context->getVariable("site"), "/");
		$escudoArchivo = rtrim($this->context->getVariable("raizDocumento"), "/")."/images/cerural.jpg";
		$escudo = $inicio."/images/cerural.jpg?v=".(is_file($escudoArchivo) ? filemtime($escudoArchivo) : time());
	?>
	<div id="navigation">
		<div class="container-fluid">
			<a href="<?php echo htmlspecialchars($inicio, ENT_QUOTES, "UTF-8")?>/" id="brand">
				<img class="brand-logo" src="<?php echo htmlspecialchars($escudo, ENT_QUOTES, "UTF-8")?>" alt="Escudo de la Institución Educativa Rural de Restrepo">
				<span class="brand-text">
					<strong>Institución Educativa Rural</strong>
					<em>de Restrepo</em>
				</span>
			</a>
			<a href="#" class="toggle-nav" rel="tooltip" data-placement="bottom" title="Menú">
                <i class="material-icons md-36">menu</i>
            </a>
            <?php if ($rol == 3) {

                /*$formSaraDataBoletin = "pagina=boletinFinal";
                $formSaraDataBoletin.= "&option=verBoletin";
                $formSaraDataBoletin.= "&curso=".$id_curso;
                $formSaraDataBoletin.= "&sede=".$id_sede;
                $formSaraDataBoletin.= "&grado=".$id_grado;
                $formSaraDataBoletin = $this->context->fabricaConexiones->crypto->codificar_url($formSaraDataBoletin,$this->enlace);*/
            ?>

			<ul class='main-nav'>
				<li class='active'>
					<a href="index.html">
						<span>Datos Personales</span>
					</a>
				</li>
				<li>
					<a href="index.html">
						<span>Boletines</span>
					</a>
				</li>
			</ul>
            <?php } ?>

			<div class="user">
				<ul class="icon-nav">

				</ul>
				<div class="dropdown">
					<a href="#" class='dropdown-toggle' data-toggle="dropdown">Bienvenido(a) <?php echo $userName?></a>
					<ul class="dropdown-menu pull-right">
						<li>
							<a href="<?php echo $linkEnd?>">Terminar sesión</a>
						</li>
					</ul>
				</div>
			</div>
		</div>
	</div>
	<div class="container-fluid" id="content">
		<div id="left">
            <?php if ($rol != 3) { ?>
			<?php        if(isset($salida["navigation"])){ include($salida["navigation"]); } ?>
            <?php } ?>
		</div>
		<div id="main">
			<div class="container-fluid">
					<?php if(isset($mensaje) && $mensaje<>""){  ?>
					<div class="alert alert-info">
						<h4>Mensaje:</h4>
						<?php echo $mensaje?>
					</div>
					<?php } ?>

			      <?php if(isset($salida["content_main"])){ include($salida["content_main"]); } ?>
				  <div class="clear"></div>
			</div>
		</div>
	</div>
	<script src="<?php echo $rutaTema?>/js/cerural-tabletools.js"></script>

	</body>

	</html>
