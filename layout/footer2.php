<!-- Optional JavaScript; choose one of the two! -->

    <!-- Option 1: Bootstrap Bundle with Popper -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.0.2/dist/js/bootstrap.bundle.min.js"
    integrity="sha384-MrcW6ZMFYlzcLA8Nl+NtUVF0sA7MsXsP1UyJoMp4YLEuNSfAP+JcXn/tWtIaxVXM"
    crossorigin="anonymous"></script>

   <!-- asset plugin datatables -->
    <script src="https://code.jquery.com/jquery-3.7.1.js"></script>
    <script src="https://cdn.datatables.net/1.12.1/js/jquery.dataTables.min.js"></script>
    <script src="https://cdn.datatables.net/1.12.1/js/dataTables.bootsrap5.min.js"></script>

    <!-- load fontawesome with cdn -->
     <script dafter src="https://use.fontawesome.com/releasses/v5.15.4/js/all.js"
     integrity="sha384-rOA1PnstxnOBLzCLMcre8ybwbTmemjzdNlIL98O7z1lUkLXozs4DHonlDtnE7pc"
     crossorigin="anonymous"></script>

     <!-- load cakeditor cdn -->
     <script src="https://cdn.ckeditor.com/4.19.0/full/ckeditor.js"></script>


     <script>
    CKEDITOR.replace('alamat', {
        filebrowserBrowseUrl: 'assets/ckfinder/ckfinder.html',
        filebrowserUploadUrl: 'assets/ckfinder/core/connector/php/connector.php?command=QuickUpload&type=Files',
        height: '400px'
    });
</script>


    <script>
      $(document).redy(function() {
        $('#example').DataTable();
      })
    </script>
    
  </body>
</html>