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
      margin-bottom: 0;
    }
    .dataTables_wrapper .top {
      display: flex;
      justify-content: space-between;
      align-items: center;
      margin-bottom: 20px;
      gap: 20px;
    }
    .dataTables_wrapper .dataTables_length {
      order: 1;
    }
    .dataTables_wrapper .dataTables_filter {
      order: 2;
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
    #discipline-table {
      width: 100%;
      border-collapse: collapse;
    }
    #discipline-table thead {
      background-color: #4CAF50;
      color: white;
    }
    #discipline-table thead th {
      padding: 12px;
      text-align: left;
      font-weight: bold;
      cursor: pointer;
      user-select: none;
    }
    #discipline-table tbody tr {
      border-bottom: 1px solid #ddd;
      transition: background-color 0.2s;
    }
    #discipline-table tbody tr:hover {
      background-color: #f5f5f5;
    }
    #discipline-table tbody td {
      padding: 10px 12px;
    }
    .dataTables_paginate {
      margin-top: 30px;
      padding-top: 20px;
      border-top: 1px solid #e0e0e0;
      text-align: center;
    }
    .dataTables_paginate .pagination {
      display: inline-flex;
      align-items: center;
      gap: 5px;
      list-style: none;
      padding: 0;
      margin: 0;
    }
    .paginate_button {
      padding: 10px 14px;
      margin: 0 2px;
      background-color: #ffffff;
      border: 1px solid #ddd;
      border-radius: 6px;
      cursor: pointer;
      transition: all 0.3s ease;
      font-weight: 500;
      font-size: 13px;
      color: #333;
      box-shadow: 0 1px 3px rgba(0, 0, 0, 0.08);
    }
    .paginate_button:hover:not(.disabled) {
      background-color: #4CAF50;
      color: white;
      border-color: #4CAF50;
      box-shadow: 0 4px 8px rgba(76, 175, 80, 0.25);
      transform: translateY(-2px);
    }
    .paginate_button.current {
      background-color: #4CAF50;
      color: white;
      border-color: #4CAF50;
      box-shadow: 0 4px 8px rgba(76, 175, 80, 0.25);
      font-weight: 600;
    }
    .paginate_button.disabled {
      opacity: 0.4;
      cursor: not-allowed;
      background-color: #f5f5f5;
    }
    .paginate_button.disabled:hover {
      box-shadow: none;
      transform: none;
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
      crea_menu(8,$conn);
      include $_SERVER['DOCUMENT_ROOT']."/Discipline/sel_discipline.php";
    ?>
  </div>

  <!-- jQuery -->
  <script src="/jquery/jquery-3.7.0.min.js"></script>
  <!-- DataTables JS -->
  <script src="/libs/DataTables/datatables.min.js"></script>

  <script>
    $(document).ready(function() {
      $('#discipline-table').DataTable({
        language: {
          url: '/libs/DataTables/it-IT.json'
        },
        pageLength: 25,
        lengthMenu: [[10, 25, 50, 100, -1], [10, 25, 50, 100, 'Tutti']],
        dom: '<"top"lf>rt<"bottom"ip>',
        searching: true,
        ordering: true,
        paging: true,
        info: true,
        stateSave: false,
        order: [[0, 'asc']]
      });
    });
  </script>
</body>
</html>
