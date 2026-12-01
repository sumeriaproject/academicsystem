<?php

if(!isset($GLOBALS["autorizado"])) {
	include("../index.php");
	exit;
}

	$component = $this->context->getVariable("component");

	$dataLoginForm  = "action=".$component["nombre"];
	$dataLoginForm .= "&bloque=".$component["nombre"];
	$dataLoginForm .= "&opcionLogin=login";
	$dataLoginForm .= "&bloqueGrupo=".$component["grupo"];
	$dataLoginForm  = $this->context->fabricaConexiones->crypto->codificar($dataLoginForm);

	$base = rtrim($this->context->getVariable("host").$this->context->getVariable("site"), "/");
	$logoArchivo = rtrim($this->context->getVariable("raizDocumento"), "/")."/images/cerural.jpg";
	$logo = $base."/images/cerural.jpg?v=".(is_file($logoArchivo) ? filemtime($logoArchivo) : time());
	$mensaje = isset($_REQUEST["mensaje"]) ? $_REQUEST["mensaje"] : "";

?>
<div id="loginContainer">
	<div class="login-panel">
		<section class="login-brand">
			<img class="login-logo" src="<?php echo htmlspecialchars($logo, ENT_QUOTES, "UTF-8")?>" alt="Escudo de la Institución Educativa Rural de Restrepo">
			<p class="login-kicker">Secretaría de Educación · Restrepo, Meta</p>
			<h1>Institución Educativa Rural de Restrepo</h1>
			<p class="login-lead">Escuela activa</p>
		</section>
		<section class="login-form-side" id="loginBox2">
			<div id="containerLoginBox">
				<p class="login-eyebrow">Sumeria</p>
				<h2>Ingreso al sistema académico</h2>
				<p class="login-help">Usa el usuario y la clave que te asignó la institución.</p>
				<?php if($mensaje !== "") { ?>
					<p class="login-error" role="alert"><?php echo htmlspecialchars($mensaje, ENT_QUOTES, "UTF-8")?></p>
				<?php } ?>
				<form name="loginForm" title="Formulario" method="post" enctype="multipart/form-data" id="loginForm">
					<fieldset id="bodyForm">
						<div class="login-field">
							<label for="atadusuario">Usuario</label>
							<input type="text" tabindex="1" data-validate="validate(required, minlength(1))" maxlength="100" id="atadusuario" name="atadusuario" class="cuadroTexto" autocomplete="username" autocapitalize="none" spellcheck="false">
						</div>
						<div class="login-field">
							<label for="atadclave">Clave</label>
							<input type="password" tabindex="2" data-validate="validate(required)" maxlength="100" id="atadclave" name="atadclave" class="cuadroTexto" autocomplete="current-password">
						</div>
						<button type="submit" tabindex="3" id="botonAceptar" name="botonAceptar" value="Aceptar">Ingresar</button>
						<input type="hidden" value="<?php echo htmlspecialchars($dataLoginForm, ENT_QUOTES, "UTF-8")?>" id="formSaraData" name="formSaraData">
					</fieldset>
				</form>
			</div>
		</section>
	</div>
</div>
