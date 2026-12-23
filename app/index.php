
<?php

$columnas = [
    'id', 'name', 'phone', 'address', 'city',
    'state', 'country', 'zip_code', 'credit_rating',
    'sales_rep_id', 'region_id', 'comments'
];

$clientes = [
    ['301','Sports,Inc','540-123-4567','72 High St','Harrisonburg','VA','US','22809','EXCELLENT','12','1',null],
    ['302','Toms Sporting Goods','540-987-6543','6741 Main St','Harrisonburg','VA','US','22809','POOR','14','1',null],
    ['303','Athletic Attire','540-123-6789','54 Market St','Harrisonburg','VA','US','22808','GOOD','14','1',null],
    ['304','Athletics For All','540-987-1234','286 Main St','Harrisonburg','VA','US','22808','EXCELLENT','12','1',null],
    ['305','Shoes for Sports','540-123-9876','538 High St','Harrisonburg','VA','US','22809','EXCELLENT','14','1',null],
    ['306','BJ Athletics','540-987-9999','632 Water St','Harrisonburg','VA','US','22810','POOR','12','1',null],
    ['403','Athletics One','717-234-6786','912 Columbia Rd','Lancaster','PA','US','17601','GOOD','14','1',null],
    ['404','Great Athletes','717-987-2341','121 Litiz Pike','Lancaster','PA','US','17602','EXCELLENT','12','1',null],
    ['405','Athletics Two','717-987-9875','435 High Rd','Lancaster','PA','US','17602','EXCELLENT','14','1',null],
    ['406','Athletes Attic','717-234-9888','101 Greenfield Rd','Lancaster','PA','US','17601','POOR','12','1',null],
    ['201','One Sport','55-112066222','82 Via Bahia','Sao Paolo',null,'Brazil',null,'EXCELLENT','12','2',null],
    ['202','Deportivo Caracas','58-28066222','31 Sabana Grande','Caracas',null,'Venezuela',null,'EXCELLENT','12','2',null],
    ['203','New Delhi Sports','91-11903338','11368 Chanakya','New Delhi',null,'India',null,'GOOD','11','4',null],
    ['204','Ladysport','1-206-104-0111','281 Queen Street','Seattle','Washington','US',null,'EXCELLENT','11','1',null],
    ['205',"Kim's Sporting Goods",'852-3693888','15 Henessey Road','Hong Kong',null,null,null,'EXCELLENT','11','4',null],
    ['206','Sportique','33-93425722253','172 Rue de Place','Cannes',null,'France',null,'EXCELLENT','13','5',null],
    ['207','Tall Rock Sports','234-16036222','10 Saint Antoine','Lagos',null,'Nigeria',null,'GOOD',null,'3',null],
    ['208','Muench Sports','49-895274449','435 Gruenestrasse','Munich',null,'Germany',null,'GOOD','13','5',null],
    ['209','Beisbol Si!','809-352666','415 Playa Del Mar','San Pedro de Macoris',null,'Dominican Republic',null,'EXCELLENT','11','6',null],
    ['210','Futbol Sonora','52-404555','5 Via Saguaro','Nogales',null,'Mexico',null,'EXCELLENT','12','2',null],
    ['211',"Helmut's Sports",'42-2111222','45 Modrany','Prague',null,'Czechoslovakia',null,'EXCELLENT','11','5',null],
    ['212','Hamada Sport','20-31209222','47A Corniche','Alexandria',null,'Egypt',null,'EXCELLENT','13','3',null],
    ['213','Sports Emporium','1-415-555-6281','4783 168th Street','San Francisco','CA','US',null,'EXCELLENT','11','1',null],
    ['214','Sports Retail','1-716-555-7777','115 Main Street','Buffalo','NY','US',null,'POOR','11','1',null],
    ['215','Sports Russia','7-0953892444','7070 Yekatamina','Saint Petersburg',null,'Russia',null,'POOR','11','5',null]
];

?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>SG - Clientes</title>

    <style>
        body {
            font-family: Arial, sans-serif;
            background: #f4f4f4;
            padding: 20px;
        }

        h1 {
            text-align: center;
            color: #263445;
        }

        .tabla {
            background: white;
            padding: 15px;
            overflow-x: auto;
            border-radius: 8px;
        }

        table {
            width: 100%;
            border-collapse: collapse;
            font-size: 13px;
        }

        th, td {
            border: 1px solid #ddd;
            padding: 10px;
            text-align: left;
        }

        th {
            background: #263445;
            color: white;
        }

        tr:nth-child(even) {
            background: #eee;
        }
    </style>
</head>

<body>

    <h1>Tabla S_CUSTOMER</h1>

    <div class="tabla">

        <h3>Total de registros: <?= count($clientes) ?></h3>

        <table>
            <thead>
                <tr>
                    <?php foreach ($columnas as $columna): ?>
                        <th><?= htmlspecialchars($columna) ?></th>
                    <?php endforeach; ?>
                </tr>
            </thead>

            <tbody>
                <?php foreach ($clientes as $cliente): ?>
                    <tr>
                        <?php foreach ($cliente as $dato): ?>
                            <td>
                                <?= htmlspecialchars($dato ?? 'NULL') ?>
                            </td>
                        <?php endforeach; ?>
                    </tr>
                <?php endforeach; ?>
            </tbody>
        </table>

    </div>

</body>
</html>
