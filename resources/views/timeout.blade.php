<!doctype html>
<title>Timeout Page</title>
<style>
  body { text-align: center; padding: 150px;background-color:#3f5d3e;color:#ffffff !important; }
  h1 { font-size: 50px; }
  body { font: 20px Helvetica, sans-serif; }
  article { display: block; text-align: center; width: 650px; margin: 0 auto; }
  a { color: #dc8100; text-decoration: none; }
  a:hover { color: #333; text-decoration: none; }
  .image-back {
    border-radius: 12px;
    padding: 20px;
    background: #fff;
}
button.registrsbmt_btns {
	font-family: 'Open Sans', sans-serif !important;
    border: 1.2px solid #feaf07;
    transition: 0.3s ease all;
    position: relative;
    overflow: hidden;
    border-radius: 8px;
    z-index: 1;
    text-transform: uppercase;
    background: #3f5c3d;
    color: #feaf07;
    padding: 10px 30px;
    font-size: 16px;
    font-weight: 400;
    text-align: center;
    justify-content: center;
    min-height: 40px;
    letter-spacing: 0;
    width: 30%;
}
button.registrsbmt_btns:hover {
    color: #0E4749;
}
button.registrsbmt_btns:hover:after {
    transform: translateX(0);
}
button.registrsbmt_btns:after {
    content: "";
    position: absolute;
    left: 0;
    top: 0;
    transform: translateX(-100%);
    width: 100%;
    height: 100%;
    background: #fff;
    transition: 0.3s ease all;
    z-index: -1;
}
</style>

<article class="main-artical">
    <div class="form_admin_inr pt-2 pb-10">
								<div class="admin_logos" style="width:100%;text-align:center;">
									<a class="cstm_form_logo">	
										<img class="logos_login image-back" src="../assets/img/corporate-logo.webp" alt="Icon">  
									</a>
								</div>
    <div>
        <p>You have been timed out please return to Partner Registration</p>
		
		<div class="items-center justify-between heigth_btncstn">
									<button type="submit" class="registrsbmt_btns mb-3">Return</button>
								</div>
    </div>
</article>