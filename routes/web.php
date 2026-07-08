<?php

use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
});
Route::get('/categorias', function () {

    $categorias = json_decode(json_encode([
        ["codigo" => "A02", "categoria" => "Medicamentos para el tratamiento de Trastornos causados por Ácidos"],
        ["codigo" => "A03", "categoria" => "Medicamentos contra Trastornos Funcionales Gastrointestinales"],
        ["codigo" => "A04", "categoria" => "Medicamentos Antieméticos y Antinauseosos"],
        ["codigo" => "A06", "categoria" => "Medicamentos para el Estreñimiento"],
        ["codigo" => "A07", "categoria" => "Medicamentos Antidiarreicos, Antiinflamatorios y Antiinfecciosos Intestinales"],
        ["codigo" => "A10", "categoria" => "Medicamentos usados en Diabetes"],
        ["codigo" => "A11", "categoria" => "Vitaminas"],
        ["codigo" => "A12", "categoria" => "Suplementos Minerales"],
    ]));

    $html = "<h2>Listado de Categorías</h2>";
    $html .= "<table border='1' cellpadding='8'>";
    $html .= "<tr><th>Código</th><th>Categoría</th></tr>";

    foreach ($categorias as $categoria) {
        $html .= "<tr>";
        $html .= "<td>$categoria->codigo</td>";
        $html .= "<td>$categoria->categoria</td>";
        $html .= "</tr>";
    }

    $html .= "</table>";

    return $html;
});
Route::get('/medicamentos', function () {

    $medicamentos = json_decode(json_encode([
        ["codigo"=>"A02BA02","numero"=>1,"nombre"=>"Ranitidina","dosis"=>"50 mg","forma"=>"Líquidos parenterales","via"=>"IM/IV"],
        ["codigo"=>"A02BA03","numero"=>2,"nombre"=>"Famotidina","dosis"=>"40 mg","forma"=>"Sólidos orales","via"=>"VO"],
        ["codigo"=>"A02BC01","numero"=>3,"nombre"=>"Omeprazol","dosis"=>"20 mg","forma"=>"Sólidos orales","via"=>"VO"],
        ["codigo"=>"A02BC01","numero"=>4,"nombre"=>"Omeprazol","dosis"=>"40 mg","forma"=>"Sólidos parenterales","via"=>"IV"],
        ["codigo"=>"A03BA01","numero"=>1,"nombre"=>"Atropina (Sulfato)","dosis"=>"0.5–1 mg/mL","forma"=>"Líquidos parenterales","via"=>"SC/IM/IV"],
        ["codigo"=>"A03BA03","numero"=>2,"nombre"=>"Hiosciamina (bromuro de n-butil hioscina)","dosis"=>"10 mg","forma"=>"Sólidos orales","via"=>"VO"],
        ["codigo"=>"A03BA03","numero"=>3,"nombre"=>"Hiosciamina (bromuro de n-butil hioscina)","dosis"=>"20 mg/mL","forma"=>"Líquidos parenterales","via"=>"IM/IV"],
        ["codigo"=>"A03FA01","numero"=>4,"nombre"=>"Metoclopramida (clorhidrato)","dosis"=>"5 mg/mL","forma"=>"Líquidos parenterales","via"=>"IM/IV"],
        ["codigo"=>"A03FA01","numero"=>5,"nombre"=>"Metoclopramida (clorhidrato)","dosis"=>"10 mg","forma"=>"Sólidos orales","via"=>"VO"],
        ["codigo"=>"A04AA01","numero"=>1,"nombre"=>"Ondansetron","dosis"=>"8 mg","forma"=>"Sólidos orales","via"=>"VO"],
        ["codigo"=>"A04AA01","numero"=>2,"nombre"=>"Ondansetron","dosis"=>"2 mg/mL","forma"=>"Líquidos parenterales","via"=>"IV"],
        ["codigo"=>"A04AA02","numero"=>3,"nombre"=>"Granisetron","dosis"=>"1 mg","forma"=>"Sólidos orales","via"=>"VO"],
        ["codigo"=>"A04AA02","numero"=>4,"nombre"=>"Granisetron","dosis"=>"1 mg/mL","forma"=>"Líquidos parenterales","via"=>"IV"],
        ["codigo"=>"R06AA11","numero"=>5,"nombre"=>"Dimenhidrinato","dosis"=>"50 mg","forma"=>"Sólidos orales","via"=>"VO"],
        ["codigo"=>"R06AA11","numero"=>6,"nombre"=>"Dimenhidrinato","dosis"=>"50 mg/mL","forma"=>"Líquidos parenterales","via"=>"IM/IV"],
    ]));

    $html = "<h2>Listado de Medicamentos</h2>";
    $html .= "<table border='1' cellpadding='8'>";
    $html .= "<tr>
                <th>Código</th>
                <th>Nº</th>
                <th>Nombre</th>
                <th>Dosis</th>
                <th>Forma farmacéutica</th>
                <th>Vía de administración</th>
              </tr>";

    foreach ($medicamentos as $medicamento) {
        $html .= "<tr>";
        $html .= "<td>$medicamento->codigo</td>";
        $html .= "<td>$medicamento->numero</td>";
        $html .= "<td>$medicamento->nombre</td>";
        $html .= "<td>$medicamento->dosis</td>";
        $html .= "<td>$medicamento->forma</td>";
        $html .= "<td>$medicamento->via</td>";
        $html .= "</tr>";
    }

    $html .= "</table>";

    return $html;
});
Route::get('/clientes/vip', function () {

    $clientes = json_decode(json_encode([
        ["id"=>1,"nombre"=>"Gabriela Abrego","telefono"=>"7777-1111","puntos"=>250],
        ["id"=>2,"nombre"=>"Johanna Castellanos","telefono"=>"7777-2222","puntos"=>180],
        ["id"=>3,"nombre"=>"Carlos Hernández","telefono"=>"7777-3333","puntos"=>300]
    ]));

    $html = "<h1>Catálogo de Clientes VIP</h1>";
    $html .= "<table border='1' cellpadding='8'>";
    $html .= "<tr><th>ID</th><th>Nombre</th><th>Teléfono</th><th>Puntos</th></tr>";

    foreach($clientes as $cliente){
        $html .= "<tr>";
        $html .= "<td>$cliente->id</td>";
        $html .= "<td>$cliente->nombre</td>";
        $html .= "<td>$cliente->telefono</td>";
        $html .= "<td>$cliente->puntos</td>";
        $html .= "</tr>";
    }

    $html .= "</table>";

    echo $html;

});
Route::get('/proveedores/internacionales', function () {

    $proveedores = json_decode(json_encode([
        ["empresa"=>"Pfizer","pais_origen"=>"Estados Unidos","medicamento_principal"=>"Ibuprofeno","tiempo_entrega_dias"=>10],
        ["empresa"=>"Bayer","pais_origen"=>"Alemania","medicamento_principal"=>"Aspirina","tiempo_entrega_dias"=>18],
        ["empresa"=>"Roche","pais_origen"=>"Suiza","medicamento_principal"=>"Paracetamol","tiempo_entrega_dias"=>12]
    ]));

    $html = "<h1>Panel de Proveedores Internacionales</h1>";
    $html .= "<table border='1' cellpadding='8'>";
    $html .= "<tr><th>Empresa</th><th>País</th><th>Medicamento</th><th>Entrega</th></tr>";

    foreach($proveedores as $proveedor){

        $mensaje="";

        if($proveedor->tiempo_entrega_dias>15){
            $mensaje=" (Demora Crítica)";
        }

        $html .= "<tr>";
        $html .= "<td>$proveedor->empresa</td>";
        $html .= "<td>$proveedor->pais_origen</td>";
        $html .= "<td>$proveedor->medicamento_principal</td>";
        $html .= "<td>$proveedor->tiempo_entrega_dias días $mensaje</td>";
        $html .= "</tr>";
    }

    $html .= "</table>";

    echo $html;

});
Route::get('/lotes/inventario', function () {

    $lotes = json_decode(json_encode([
        ["codigo_lote"=>"L001","nombre_medicamento"=>"Insulina","cantidad_cajas"=>20,"temperatura_requerida_celsius"=>4],
        ["codigo_lote"=>"L002","nombre_medicamento"=>"Amoxicilina","cantidad_cajas"=>35,"temperatura_requerida_celsius"=>22],
        ["codigo_lote"=>"L003","nombre_medicamento"=>"Vacuna COVID","cantidad_cajas"=>15,"temperatura_requerida_celsius"=>5]
    ]));

    $html = "<h1>Inventario Automatizado de Lotes</h1>";
    $html .= "<table border='1' cellpadding='8'>";
    $html .= "<tr><th>Código</th><th>Medicamento</th><th>Cajas</th><th>Temperatura</th></tr>";

    foreach($lotes as $lote){

        $cadena="";

        if($lote->temperatura_requerida_celsius<=5){
            $cadena=" (Requiere Cadena de Frío)";
        }

        $html .= "<tr>";
        $html .= "<td>$lote->codigo_lote</td>";
        $html .= "<td>$lote->nombre_medicamento $cadena</td>";
        $html .= "<td>$lote->cantidad_cajas</td>";
        $html .= "<td>$lote->temperatura_requerida_celsius °C</td>";
        $html .= "</tr>";
    }

    $html .= "</table>";

    echo $html;

});