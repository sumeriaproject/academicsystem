<div id="main_user">
		<div class="page-header">
					<div class="pull-left">
						<h1></h1>
					</div>
		</div>
		<div class="row-fluid">
			<div class="span12">
				<div class="box box-bordered">
						<div class="box-title">
						<h3><i class="icon-edit"></i> Mi Usuario</h3>
						
					</div>
					<div class="box-content nopadding">
						<form action="index.php" method="POST" class='form-horizontal form-bordered'>
      						<div class="control-group">
								<label for="textfield" class="control-label">Identificación</label>
								<div class="controls">
									<?php echo $userDataByID['IDENT']?>
								</div>
							</div>
							<div class="control-group">
								<label for="textfield" class="control-label">Nombre</label>
								<div class="controls">
									<?php echo $userDataByID['NOMBRE']?> <?php echo $userDataByID['NOMBRE2']?>
								</div>
							</div>
							<div class="control-group">
								<label for="textfield" class="control-label">Apellido</label>
								<div class="controls">
									<?php echo $userDataByID['APELLIDO']?> <?php echo $userDataByID['APELLIDO2']?>
								</div>
							</div>
							<div class="control-group">
								<label for="textfield" class="control-label">Correo</label>
								<div class="controls">
									<?php echo $userDataByID['CORREO']?>
								</div>
							</div>
							<div class="control-group">
								<label for="textfield" class="control-label">Rol</label>
								<div class="controls">
									<?php echo $userDataByID['ROL']?>
								</div>
							</div>
						<input type='hidden' name='formSaraData' value="<?php echo $formSaraData?>">

						</form>
					</div>
				</div>
			</div>
	</div>
					
</div>
