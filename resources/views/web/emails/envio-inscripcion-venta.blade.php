<html>
<head>
<style type="text/css">
	body {
		margin: 0;
	}
	table {
		border-spacing: 0;
	}
	td {
		padding: 0;
	}
	img {
		border: 0;
	}
	.wrapper {
		width: 100%;
		table-layout: fixed;
		background-color: #f2f2f2;
		padding-bottom: 60px;
	}
	table.main {
		background-color: #fff;
		font-family: sans-serif;
		color: #4a4a4a;
		box-shadow: 0 0 25px rgba(0, 0, 0, .15 );
		text-align: center;
	}
	h1 {
		font-size: 28px;
		line-height: 38px;
		text-align: left;
		margin: 0;
	}
	h2 {
		font-size:28px;
		line-height: 32px;
	}
	h3 {
		font-size: 22px;
	}
	h4 {
		font-size: 15px;
		line-height: 20px;
	}
	p {
		font-family: sans-serif;
	}
	a {
		font-family: sans-serif;
	}
	p.p1 {
		text-align: left;
		font-size: 20px; 
		line-height: 30px; 
		margin: 0;
	}
	p.p2 {
		text-align: left;
		font-size: 16px; 
		line-height: 22px; 
		margin: 0;
	}
	p.p3 {
		text-align: left;
		font-size: 14px; 
		line-height: 22px; 
		margin: 0;
	}
	p.p4 {
		text-align: center;
		font-size: 13px; 
		line-height: 15px; 
		margin: 0;
	}
	.p-td {
		font-size: 14px;
		margin: 0;
	}
	p.super-p {
		font-size: 18px;
		margin: 0;
	}
	.social {
		width: 38px;
	}
	.social-media {
		padding: 12px 12px 12px 62px;
	}
	.button {
		background-color: #0090DA;
		color: #fff;
		text-decoration: none;
		font-weight: bold;
		border-radius: 5px;
		font-size: 16px;
	}
	.link {
		text-decoration: none;
		font-weight: bold;
		color: #666666;
		font-size: 12px;
		font-weight: bold;
	}
	.text-left {
		text-align: left;
	}
	.pa {
		padding: 10px 6px;
	}
    .boton {
        background-color: #4CAF50; /* Verde */
        color: white;
        padding: 15px 30px;
        border: none;
        border-radius: 8px;
        font-size: 16px;
        cursor: pointer;
        text-decoration: none; /* Si es una etiqueta <a> */
    }
	@media (max-width: 620px){
		img.img-xs {
			width: 65px;
		}
		.font-xs {
			font-size: 14px !important;
		}
		table.main {
			width: 100%;
			max-width: 600px;
		}
		table.column-150 {
			width: 180px !important;
			margin: 0 auto;
		}
		table.column {
			width: 100%;
			padding: 0 20px;
		}
		td.padding-mob {
			padding: 10px 20px 20px !important;
		}
		.text-center-xs {
			text-align: center !important;
		}
	}
</style>
</head>
<body>
	<center class="wrapper">
		<table class="main" width="100%">
			<tr>
				<td style="background-color: #fff !important;">
					<table border="0" bgcolor="#fff" style="background:#fff !important; background-color: #fff !important;" cellspacing="0" cellpadding="0" width="100%">
						<tr>
							<td>
								<table border="0" cellspacing="0" cellpadding="0" class="column" align="center" width="100%">
									<tr>
										<td height="25"></td>
									</tr>
									<tr>
										<td class="text-center-xs" style="padding: 0 20px;text-align: left;">
											<a href="{{ url('/')}}"><img width="150" src="{{asset('assets/images/brand-logos/'.config('app.logo_email'))}}" alt="Logo K-Leu"></a>
										</td>
										<td class="text-center-xs" style="padding: 0 20px;text-align: left;">
											<p class="text-primaty">{{ucwords(config('app.cliente'))}}</p>
										</td>
									</tr>
									<tr>
										<td height="25"></td>
									</tr>
								</table>
							</td>
						</tr>

					</table>
				</td>
			</tr>
			<tr>
				<td style="padding: 0 30px">
					<p height="5"><hr style="border: 2px solid #555555" /></td>
			</tr>
			<tr>
				<td style="padding: 0 30px">
					<h1>
                        <span style="color: #028fdc;">
                            <b>
                                {{$datos['nombreCompleto']}}
                            </b>
                        </span>
                    </h1>
				</td>
			</tr>
			<tr>
				<td style="padding: 0 30px">
					<p class="p1">
                        Favor ingresa al siguiente link para finalizar el flujo de inscripción del medio de pago.
                    </p>
				</td>
			</tr>         
			<tr>
				<td>
					<table border="0" bgcolor="#fff" style="margin-left:25px; background:#fff !important; background-color: #fff !important;" cellspacing="2" cellpadding="0" width="100%">
						<tr>
							<td style="text-align: left;">Monto Aporte:</td>
							<td style="text-align: left;">{{$datos['monto']}}</td>
						</tr>
						<tr>
							<td style="text-align: left;">Medio de Pago:</td>
							<td style="text-align: left;">{{$datos['medioPagoTitulo']}}</td>
						</tr>
					</table>
				</td>
			</tr>
			<tr>
				<td height="30"></td>
			</tr>            
			<tr>
				<td style="padding: 0 30px" style="text-align: center;">
                    <a href="{{$datos['url']}}" target="_blank" class="boton">FINALIZAR PROCESO</a>
                </td>
			</tr>             
			<!-- BLANK SPACE -->
			<tr>
				<td height="30"></td>
			</tr>
			<!-- BLANK SPACE -->
			<tr>
				<td height="30"></td>
			</tr>			
			<!-- BLANK SPACE -->
			<tr>
				<td height="60"></td>
			</tr>					
		</table> <!-- End Main Class -->
	</center> <!-- End Wrapper -->
</body>
</html>