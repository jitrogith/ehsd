<!--<!DOCTYPE html>-->
<!--<html>-->
<!--<head>-->
<!--    <title>Data Pengujian Teknis - Balai <?= $balai->balai ?></title>-->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/handsontable@13.0.0/dist/handsontable.full.min.css">
    <script src="https://cdn.jsdelivr.net/npm/handsontable@13.0.0/dist/handsontable.full.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    <script src="https://cdn.jsdelivr.net/npm/xlsx@0.18.5/dist/xlsx.full.min.js"></script>

    <style>
        #hot { 
            width: 100%; 
            margin-top: 20px; 
            overflow: auto;
			box-shadow: 0 2px 6px rgba(0, 0, 0, 0.08);		
        }
        #hot .htCore td,
        #hot .htCore th {
            font-size: 14px !important;
            line-height: 1.4em;
        }
        #hot .ht_master table {
            border: 1px solid grey !important;
            border-collapse: collapse;
        }
        #hot .ht_master table td,
        #hot .ht_master table th {
            border: 1px solid #ccc !important;
        }
        .btn-group { margin-top: 15px; }
        /*button { padding: 8px 15px; margin-right: 10px; }*/
        .htCenter { text-align: center !important; }
        .htInvalid { background-color: #fdd; color: #a00; }
        .wrap-text {
            white-space: normal !important;
            overflow-wrap: break-word !important;
            word-break: break-word;
        }
        .htCore thead th,
        .ht_clone_top thead th {
            background-color: #4D72DE !important;
            color: white !important;
            white-space: normal !important;
            overflow-wrap: break-word !important;
            word-break: break-word;
            text-align: center;
            vertical-align: middle !important;
            height: 40px !important; 
            max-height: 40px;
            line-height: 1.2em !important;
            padding: 8px;
			font-weight: 600;
        }
        .editable-cell {
            background-color: #fff8dc !important; /* kuning muda (cornsilk) */
        }
		
		.ht_master .htCore {
			border: 1px solid #5c636a !important;
		}
		.ht_master .htCore td, {
			/*.ht_master .htCore th {*/
			  border: 1px solid #5c636a !important;
		}
		.handsontable {
			font-family: Arial, sans-serif;
			font-size: 14px;
		}

		.handsontable td, 
		.handsontable th {
			font-family: Arial, sans-serif;
			font-size: 14px;
		}
		.highlight-row {
		  background-color: #fef3c7 !important;  /* kuning muda */
		  font-weight: 600;
		}

		tr.selected-row td {
			position: relative;
		}

		tr.selected-row td::after {
			content: '';
			position: absolute;
			inset: 0;
			background-color: rgba(0, 123, 255, 0.15); /* biru transparan */
			pointer-events: none;
			z-index: 1;
		}

    </style>
    
    <style>
        .cat-title {
            font-weight:600; 
            text-align:center;
            padding: 10px;
        }
    </style>
<!--</head>-->
<!--<body>-->