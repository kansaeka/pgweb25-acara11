<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8" />
    <meta http-equiv="X-UA-Compatible" content="IE=edge" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />

    <!-- Bootstrap CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">

    <!-- Leaflet CSS -->
    <link rel="stylesheet" href="https://unpkg.com/leaflet@1.7.1/dist/leaflet.css" />

    <title>WebGIS Geoserver Sleman</title>

    <!-- Google Font: Poppins -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet">

    <style>
        body {
            margin: 0;
            padding: 0;
            font-family: 'Poppins', sans-serif;
        }
        #map {
            width: 100%;
            height: 70vh; /* Adjusted height */
            border-radius: 8px;
            box-shadow: 0 4px 12px rgba(0,0,0,0.15);
        }

        .navbar {
            box-shadow: 0 2px 8px rgba(0,0,0,0.1);
        }

        .card {
            border: none;
            border-radius: 8px;
            box-shadow: 0 4px 12px rgba(0,0,0,0.1);
            transition: transform 0.2s ease-in-out;
        }

        .card:hover {
            transform: translateY(-5px);
        }

        .btn-primary {
            background-color: #007bff;
            border-color: #007bff;
        }

        .btn-primary:hover {
            background-color: #0056b3;
            border-color: #0056b3;
        }


        /* -------- LEGEND STYLE -------- */
        .legend {
            padding: 10px;
            font: 14px 'Poppins', Arial, Helvetica, sans-serif;
            background: rgba(255, 255, 255, 0.9);
            box-shadow: 0 0 15px rgba(0,0,0,0.2);
            border-radius: 8px;
            color: #333;
            width: auto; /* adjust width automatically */
            min-width: 180px; /* minimum width */
        }
        .legend-toggle {
            font-weight: 600;
            font-size: 16px;
            cursor: pointer;
            margin-bottom: 5px;
            user-select: none;
            color: #007bff;
            text-align: center;
        }
        .legend-content {
            display: block; /* Show by default */
        }
        .legend-item {
            display: flex;
            align-items: center;
            margin-bottom: 5px;
        }
        .legend-icon {
            width: 20px;
            height: 20px;
            margin-right: 8px;
            vertical-align: middle;
        }
        .legend img {
            width: 100%;
            height: auto;
            margin-bottom: 10px;
        }
        .legend h6 {
            margin: 10px 0 5px 0;
            font-weight: bold;
            font-size: 14px;
        }
    </style>
</head>

<body>

<nav class="navbar navbar-expand-lg navbar-dark bg-primary">
  <div class="container-fluid">
    <a class="navbar-brand" href="#">WebGIS Sleman</a>
    <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav" aria-controls="navbarNav" aria-expanded="false" aria-label="Toggle navigation">
      <span class="navbar-toggler-icon"></span>
    </button>
    <div class="collapse navbar-collapse" id="navbarNav">
      <ul class="navbar-nav ms-auto">
        <li class="nav-item">
          <a class="nav-link active" aria-current="page" href="#">Home</a>
        </li>
        <li class="nav-item">
          <a class="nav-link" href="#">About</a>
        </li>
        <li class="nav-item">
          <a class="nav-link" href="#">Contact</a>
        </li>
      </ul>
    </div>
  </div>
</nav>

<div class="container mt-4">
    <h1 class="text-center mb-4">Peta Interaktif Kabupaten Sleman</h1>
    <div class="row">
        <div class="col-12">
            <div id="map"></div>
        </div>
    </div>

    <div class="row mt-5">
        <div class="col-md-4">
            <div class="card">
                <div class="card-body">
                    <h5 class="card-title">Data Kecamatan</h5>
                    <p class="card-text">Informasi detail mengenai data kependudukan di setiap kecamatan di Kabupaten Sleman.</p>
                    <a href="#" class="btn btn-primary">Lihat Detail</a>
                </div>
            </div>
        </div>
        <div class="col-md-4">
            <div class="card">
                <div class="card-body">
                    <h5 class="card-title">Jaringan Jalan</h5>
                    <p class="card-text">Visualisasi jaringan jalan utama yang ada di wilayah Kabupaten Sleman.</p>
                    <a href="#" class="btn btn-primary">Lihat Detail</a>
                </div>
            </div>
        </div>
        <div class="col-md-4">
            <div class="card">
                <div class="card-body">
                    <h5 class="card-title">Tingkat Pengangguran</h5>
                    <p class="card-text">Peta tematik yang menunjukkan tingkat pengangguran di berbagai wilayah di Sleman.</p>
                    <a href="#" class="btn btn-primary">Lihat Detail</a>
                </div>
            </div>
        </div>
    </div>
</div>


<!-- Leaflet JS -->
<script src="https://unpkg.com/leaflet@1.7.1/dist/leaflet.js"></script>
<!-- Bootstrap JS -->
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>

<script>
// ===============================
// MAP DASAR
// ===============================
var map = L.map("map").setView([-7.732521, 110.402376], 11);

var osm = L.tileLayer("https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png", {
    maxZoom: 19,
    attribution: "© OpenStreetMap contributors",
});

var esriImagery = L.tileLayer('https://server.arcgisonline.com/ArcGIS/rest/services/World_Imagery/MapServer/tile/{z}/{y}/{x}', {
    attribution: 'Tiles &copy; Esri &mdash; Source: Esri, i-cubed, USDA, USGS, AEX, GeoEye, Getmapping, Aerogrid, IGN, IGP, UPR-EGP, and the GIS User Community'
});

var esriStreetMap = L.tileLayer('https://server.arcgisonline.com/ArcGIS/rest/services/World_Street_Map/MapServer/tile/{z}/{y}/{x}', {
    attribution: 'Tiles &copy; Esri &mdash; Source: Esri, DeLorme, NAVTEQ, USGS, Intermap, iPC, NRCAN, Esri Japan, METI, Esri China (Hong Kong), Esri (Thailand), TomTom, 2012'
});

var cartoDB_Positron = L.tileLayer('https://{s}.basemaps.cartocdn.com/light_all/{z}/{x}/{y}{r}.png', {
	attribution: '&copy; <a href="https://www.openstreetmap.org/copyright">OpenStreetMap</a> contributors &copy; <a href="https://carto.com/attributions">CARTO</a>',
	subdomains: 'abcd',
	maxZoom: 20
});

var cartoDB_DarkMatter = L.tileLayer('https://{s}.basemaps.cartocdn.com/dark_all/{z}/{x}/{y}{r}.png', {
	attribution: '&copy; <a href="https://www.openstreetmap.org/copyright">OpenStreetMap</a> contributors &copy; <a href="https://carto.com/attributions">CARTO</a>',
	subdomains: 'abcd',
	maxZoom: 20
});

// Set default basemap
osm.addTo(map);


// ===============================
// LAYER WMS DARI GEOSERVER
// ===============================
var desa = L.tileLayer.wms(
    "http://localhost:8080/geoserver/pgweb/wms",
    {
        layers: "pgweb:admin_sleman",
        format: "image/png",
        transparent: true
    }
).addTo(map);

var jalan = L.tileLayer.wms(
    "http://localhost:8080/geoserver/pgweb/wms",
    {
        layers: "pgweb:JALAN_LN_25K",
        format: "image/png",
        transparent: true
    }
).addTo(map);

var kecamatan = L.tileLayer.wms(
    "http://localhost:8080/geoserver/pgweb/wms",
    {
        layers: "pgweb:penduduk_sleman_view",
        format: "image/png",
        transparent: true
    }
).addTo(map);

var pengangguran = L.tileLayer.wms(
    "https://geoportal.slemankab.go.id/geoserver/wms",
    {
        layers: "geonode:pengangguran_sleman_2024",
        format: "image/png",
        transparent: true
    }
).addTo(map);

// ===============================
// LAYER CONTROL
// ===============================
var baseLayers = {
    "OpenStreetMap": osm,
    "Esri World Imagery": esriImagery,
    "Esri World Street Map": esriStreetMap,
    "CartoDB Positron": cartoDB_Positron,
    "CartoDB DarkMatter": cartoDB_DarkMatter
};

var overlayLayers = {
    "Administrasi Kecamatan": desa,
    "Jalan": jalan,
    "Data Kecamatan": kecamatan,
    "Tingkat Pengangguran": pengangguran
};

L.control.layers(baseLayers, overlayLayers).addTo(map);

// ===============================
// LEGEND CONTROL (Collapsible)
// ===============================
var legend = L.control({ position: "bottomleft" });

legend.onAdd = function(map) {
    var div = L.DomUtil.create("div", "legend");
    div.innerHTML += '<h5>Legenda</h5>';

    var legendUrl = "http://localhost:8080/geoserver/pgweb/wms?" +
        "SERVICE=WMS&" +
        "REQUEST=GetLegendGraphic&" +
        "VERSION=1.0.0&" +
        "FORMAT=image/png&" +
        "LAYER=pgweb:admin_sleman&" +
        "STYLE=admin_sleman&" +  // <<< ini bagian pentingnya
        "WIDTH=20&HEIGHT=10&" +
        "transparent=true";

    div.innerHTML += '<img src="' + legendUrl + '">';
    return div;
};

legend.addTo(map);



</script>

</body>
</html>