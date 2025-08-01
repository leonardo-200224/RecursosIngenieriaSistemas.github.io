<div class="modal fade " id="loading-modal" data-bs-backdrop="static" data-bs-keyboard="false" tabindex="-1" aria-labelledby="staticBackdropLabel" aria-hidden="true">
  <div class="modal-dialog modal-dialog-centered modal-sm">
    <div class="modal-content">

      <div class="modal-body">
        <div class="d-flex align-items-center text-primary">
          <strong role="status">Loading...</strong>
          <div class="spinner-border ms-auto" aria-hidden="true"></div>
        </div>
      </div>


    </div>
  </div>
</div>
<!-- General JS Scripts -->

<script>
  const base_url = "<?= BASE_URL ?>";
</script>



<!-- JS Libraies -->
<script src="<?= resource("modules/jquery.min.js") ?>"></script>
<script src="<?= resource("modules/nicescroll/jquery.nicescroll.min.js") ?>"></script>
<script src="<?= resource("modules/bootstrap/js/bootstrap.min.js") ?>"></script>
<script src="<?= resource("modules/sweetalert/sweetalert2.all.min.js") ?>"></script>
<script src="<?= resource("modules/select2/js/select2.full.min.js") ?>"></script>
<script src="<?= resource("modules/datatables/datatables.min.js") ?>"></script>
<script src="<?= resource("modules/pdfmake/pdfmake.min.js") ?>"></script>

<!-- Page Specific JS File -->
<script src="<?= resource("js/Archivo.js") ?>"></script>
<!-- Page Other JS File -->
<?=isset($footer)? $footer : ""?>
</body>

</html>