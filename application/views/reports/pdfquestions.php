<!DOCTYPE html>
    <html lang="en">
    <head>
        <meta charset="utf-8">
        <title>Questions Print</title>
        <link rel="stylesheet" href="style.css" media="all" />
        <style type="text/css">
            @font-face {
                font-family: SourceSansPro;
                src:url(<?php echo base_url('backend/report/SourceSansPro-Regular.ttf'); ?>);
            }
            .clearfix:after {
                content: "";
                display: table;
                clear: both;
            }
            a {
                color: #0087C3;
                text-decoration: none;
            }
            body {
                position: relative;
                width: 90%;
                height: 29.7cm;
                margin: 0 auto;
                color: #555555;
                background: #FFFFFF;
                font-family: Arial, sans-serif;
                font-size: 12px;
                font-family: SourceSansPro;
            }
            header {
                padding: 10px 0;
                margin-bottom: 20px;
                border-bottom: 1px solid #AAAAAA;
            }
            #logo {
                float: left;
                margin-top: 8px;
            }
            #logo img {
                height: 70px;
            }
            #company {
                float: right;
                text-align: right;
            }
            #details {
                margin-bottom: 5px;
            }
            #client {
                padding-left: 6px;
                border-left: 6px solid #0087C3;
                float: left;
            }
            #client .to {
                color: #777777;
            }
            h2.name {
                font-size: 1.4em;
                font-weight: normal;
                margin: 0;
            }
            #invoice {
                float: right;
                text-align: right;
            }
            #invoice h1 {
                color: #0087C3;
                font-size: 2.4em;
                line-height: 1em;
                font-weight: normal;
                margin: 0  0 10px 0;
            }
            #invoice .date {
                font-size: 1.1em;
                color: #777777;
            }
            table {
                width: 100%;
                border-collapse: collapse;
                border-spacing: 0;
                margin-bottom: 20px;
            }
            table th{
                padding: 20px;
                background: #EEEEEE;
                text-align: center;
                border-bottom: 1px solid #FFFFFF;
            }
            table td {
                padding: 10px;
                background: #EEEEEE;
                text-align: center;
                border-bottom: 1px solid #FFFFFF;
            }
            table th {
                white-space: nowrap;
                font-weight: normal;
            }
            table td {
                text-align: right;
            }
            table td h3{
                color: #0096D3;
                font-size: 1.2em;
                font-weight: normal;
                margin: 0 0 0.2em 0;
            }
            table .no {
                color: #555555;
                font-size: 1.2em;
            }
            table .desc {
                text-align: center;
            }
            table .unit {
                background: #DDDDDD;
            }
            table .qty {
                text-align: center;
            }
            table .total {
                color: #555555;

            }
            table td.unit,
            table td.qty,
            table td.total {
                font-size: 1.2em;
            }
            table tbody tr:last-child td {
                border: none;
            }
            table tfoot td {
                padding: 10px 20px;
                background: #FFFFFF;
                border-bottom: none;
                font-size: 1.2em;
                white-space: nowrap;
                border-top: 1px solid #AAAAAA;
            }
            table tfoot tr:first-child td {
                border-top: none;
            }
            table tfoot tr:last-child td {
                color: #57B223;
                font-size: 1.4em;
                border-top: 1px solid #57B223;

            }
            table tfoot tr td:first-child {
                border: none;
            }
            #thanks{
                font-size: 2em;
                margin-bottom: 10px;
            }
            #notices{
                padding-left: 6px;
                border-left: 6px solid #0087C3;
            }
            #notices .notice {
                font-size: 1.2em;
            }
            footer {
                color: #777777;
                width: 100%;
                height: 30px;
                position: absolute;
                bottom: 0;
                border-top: 1px solid #AAAAAA;
                padding: 8px 0;
                text-align: center;
            }
        </style>
    </head>
    <body>
        <header class="clearfix">
            <table style="background: #ffffff !important;">
                <tr>
                    <td colspan="5" style="background: #ffffff !important;text-align: left; margin-top: 8px;">
                        What is your name?
                    </td>
                </tr>
                <tr>
                    <td style="background: #ffffff !important;text-align: left; margin-top: 8px;">
                        <input type="checkbox" name="a" value="a">Nouman
                    </td>
                    <td style="background: #ffffff !important;text-align: left; margin-top: 8px;">
                        <input type="checkbox" name="a" value="a">Nouman
                    </td>
                    <td style="background: #ffffff !important;text-align: left; margin-top: 8px;">
                        <input type="checkbox" name="a" value="a">Nouman
                    </td>
                    <td style="background: #ffffff !important;text-align: left; margin-top: 8px;">
                        <input type="checkbox" name="a" value="a">Nouman
                    </td>
                    <td style="background: #ffffff !important;text-align: left; margin-top: 8px;">
                        <input type="checkbox" name="a" value="a">Nouman
                    </td>
                </tr>
            </table>
        </header>
    </body>
    </html>