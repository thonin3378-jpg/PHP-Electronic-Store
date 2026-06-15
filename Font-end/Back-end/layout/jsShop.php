<div class="sidebar-overlay" data-reff=""></div>
<script src="assets/js/jquery-3.2.1.min.js"></script>
<script src="assets/js/popper.min.js"></script>
<script src="assets/js/bootstrap.min.js"></script>
<script src="assets/js/jquery.slimscroll.js"></script>
<script src="assets/js/Chart.bundle.js"></script>
<script src="assets/js/chart.js"></script>

<script src="assets/js/select2.min.js"></script>
<script src="assets/js/moment.min.js"></script>
<script src="assets/js/bootstrap-datetimepicker.min.js"></script>

<script src="assets/js/app.js"></script>

<script src="https://unpkg.com/sweetalert/dist/sweetalert.min.js"></script>
<script src="https://unpkg.com/aos@2.3.1/dist/aos.js"></script>
<script>
    
document.querySelectorAll(".btnDelete").forEach(function(button){
    button.addEventListener("click", function(event){
        event.preventDefault(); // stop direct navigation
        let link = this.getAttribute("href"); // get delete URL

        swal({
            title: "Are you sure?",
            text: "Do you wanna Delete this Product",
            icon: "warning",
            buttons: true,
            dangerMode: true,
        })
        .then((willDelete) => {
            if (willDelete) {
                window.location.href = link; // redirect to delete_doctor.php
            } else {
                swal("The doctor record is safe!");
            }
        });
    });
});
</script>
<script>
  AOS.init();
</script>