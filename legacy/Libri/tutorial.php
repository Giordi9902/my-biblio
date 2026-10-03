<!DOCTYPE HTML>
<html>
<head>
  <title>Gestione Biblioteche - (C) Organizzazione</title>
  <meta http-equiv="Content-Type" content="text/html; charset=UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <link href="/style/StileBiblios.css" rel="stylesheet" type="text/css">
  <!-- DataTables CSS -->
  <link rel="stylesheet" href="/libs/DataTables/datatables.min.css">
  <style>
    .datatable-wrapper {
      padding: 20px;
      background-color: #ffffff;
      border-radius: 4px;
      margin: 10px;
    }
    .dataTables_wrapper .dataTables_filter {
      margin-bottom: 20px;
    }
    .dataTables_filter input {
      width: 300px;
      padding: 8px 12px;
      border: 2px solid #4CAF50;
      border-radius: 4px;
      font-size: 14px;
    }
    .dataTables_length select {
      padding: 6px 12px;
      border: 1px solid #ccc;
      border-radius: 4px;
      font-size: 14px;
    }
    #libri-table {
      width: 100%;
      border-collapse: collapse;
    }
    #libri-table thead {
      background-color: #4CAF50;
      color: white;
    }
    #libri-table thead th {
      padding: 12px;
      text-align: left;
      font-weight: bold;
      cursor: pointer;
      user-select: none;
    }
    #libri-table tbody tr {
      border-bottom: 1px solid #ddd;
      transition: background-color 0.2s;
    }
    #libri-table tbody tr:hover {
      background-color: #f5f5f5;
    }
    #libri-table tbody td {
      padding: 10px 12px;
    }
    .dataTables_paginate {
      margin-top: 20px;
      text-align: center;
    }
    .paginate_button {
      padding: 8px 12px;
      margin: 0 2px;
      background-color: #f0f0f0;
      border: 1px solid #ddd;
      border-radius: 4px;
      cursor: pointer;
      transition: all 0.3s;
    }
    .paginate_button.current {
      background-color: #4CAF50;
      color: white;
      border-color: #4CAF50;
    }
    .paginate_button:hover:not(.disabled) {
      background-color: #4CAF50;
      color: white;
      border-color: #4CAF50;
    }
    .paginate_button.disabled {
      opacity: 0.5;
      cursor: not-allowed;
    }
  </style>
</head>
<body>
  <div class="container">
    <div class="biblioteca">
      Gestionale - Gestione Biblioteche
    </div>
    <?php
      include $_SERVER['DOCUMENT_ROOT']."/funzioni/funzioni.php";
      $conn=dbconnect();
      crea_menu(9,$conn);
      include $_SERVER['DOCUMENT_ROOT']."/Libri/sel_libri.php";
    ?>
  </div>
  
  <!-- jQuery -->
  <script src="https://code.jquery.com/jquery-3.7.0.min.js"></script>
  <!-- DataTables JS -->
  <script src="/libs/DataTables/datatables.min.js"></script>
  
  <script>
    $(document).ready(function() {
      $('#libri-table').DataTable({
        language: {
          url: 'https://cdn.datatables.net/plug-ins/1.13.7/i18n/it-IT.json'
        },
        pageLength: 25,
        lengthMenu: [[10, 25, 50, 100, -1], [10, 25, 50, 100, 'Tutti']],
        dom: '<"top"lf>rt<"bottom"ip>',
        searching: true,
        ordering: true,
        paging: true,
        info: true,
        stateSave: false,
        order: [[1, 'asc']]
      });
    });
  </script>
</body>
</html>
