

<!-- Header Starts Here -->
<section id="myHeader" class="header_section kandor-header-sec hy">

<header>
<nav class="navbar navbar-expand-sm">
  <div class="container">
    <a class="navbar-brand" href="/">
		<img src="/assets/front/kandor-img/kandor-logo.png" alt="Logo-Kandor">
	</a>
    <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarSupportedContent" aria-controls="navbarSupportedContent" aria-expanded="false" aria-label="Toggle navigation">
			  <span></span>
			  <span></span>
			  <span></span>
    </button>
    <div class="collapse navbar-collapse" id="navbarSupportedContent">
		
      <ul class="navbar-nav ms-auto mb-lg-0">
        <!--li class="nav-item">
          <a class="nav-link active" aria-current="page" href="#">What we do</a>
        </li>
        <li class="nav-item">
          <a class="nav-link" href="#">Why Kandor</a>
        </li>
        <li class="nav-item dropdown">
          <a class="nav-link" href="#">
            How it works
          </a>
        </li>
        <li class="nav-item">
          <a class="nav-link" href="#">Benefits</a>
        </li>
		<li class="nav-item">
          <a class="nav-link" href="#">Resources</a>
        </li-->

		<li class="nav-item">
          <a class="nav-link employee-login" href="{{url('login')}}">Employee Login 
		  <svg width="8" height="11" viewBox="0 0 8 11" fill="none" xmlns="http://www.w3.org/2000/svg">
<path d="M7.32473 3.6182C4.44985 3.44099 3.71473 1.13223 3.70652 0H0.0390894C-0.315342 2.10693 1.82768 4.5207 2.9435 5.46423C0.501826 7.16065 -0.0101379 9.74825 0.0390894 10.83H3.75575C3.91328 8.05358 6.20071 7.31025 7.32473 7.28564V3.6182Z" fill="white"/>
</svg>

		  </a>
        </li>

		<li class="nav-item">
          <a class="nav-link partner-login" href="{{url('sp_login')}}">Partner Login
		  <svg width="8" height="11" viewBox="0 0 8 11" fill="none" xmlns="http://www.w3.org/2000/svg">
<path d="M7.32473 3.6182C4.44985 3.44099 3.71473 1.13223 3.70652 0H0.0390894C-0.315342 2.10693 1.82768 4.5207 2.9435 5.46423C0.501826 7.16065 -0.0101379 9.74825 0.0390894 10.83H3.75575C3.91328 8.05358 6.20071 7.31025 7.32473 7.28564V3.6182Z" fill="white"/>
</svg>

		  </a>
        </li>

      </ul>
     
    </div>
  </div>
</nav>
</header>

</section>



<script>
    $(document).ready(function() {
        // Toggle dropdown menu on click
        $('.main-menu-toggle').click(function(e) {
            e.preventDefault();
            $(this).next('.dropdown-menu').stop(true, true).slideToggle(200);
        });

        // Close dropdown if clicked outside
        $(document).click(function(e) {
            if (!$(e.target).closest('.mynav').length) {
                $('.dropdown-menu').slideUp(200);
            }
        });
    });
</script>	
