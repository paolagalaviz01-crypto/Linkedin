<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Mensajes</title>
    
    <style>
      
        body {
            font-family: Arial, sans-serif;
            background-color: #f3f2ef; 
            margin: 0;
            padding: 0;
            color: #333;
        }
        .inbox-container {
            width: 900px; 
            margin: 20px auto; 
            display: flex;
            flex-direction: column;
            background-color: white;
            border: 1px solid #ddd;
            box-shadow: 0 0 10px rgba(0,0,0,0.1);
        }
        .inbox-header {
            display: flex;
            align-items: center;
            padding: 15px 20px;
            border-bottom: 1px solid #ddd;
        }

        .inbox-header h2 {
            font-size: 1.3rem;
            margin: 0;
            margin-right: 20px;
        }
     .search-box input {
            padding: 8px 12px;
            border: none;
            background-color: #eef3f8; 
            border-radius: 4px;
            width: 220px;
            outline: none;
        }
        .inbox-tabs { 
            display: flex;
            gap: 10px;
            background-color: white;
            padding: 10px 20px;
            border-bottom: 1px solid #ddd;
        }

        .tab-button {
            background-color: transparent;
            border: 1px solid #ccc; 
            padding: 8px 15px;
            border-radius: 20px;
            cursor: pointer;
            font-size: 14px;
            color: #555;
            transition: background-color 0.3s;
            font-weight: 600;
        }
        .tab-button.active {
            background-color: #058864; 
            color: white;
            border-color: #058864;
        }
        .content-split {
            display: flex; 
            min-height: 500px; 
        }
        .message-list-panel {
            width: 35%; 
            border-right: 1px solid #ddd;
            overflow-y: auto;
            background-color: white;
        }
        .message-detail-panel {
            width: 65%; 
            padding: 20px;
            overflow-y: auto;
            background-color: #fff;
        }
        .message-item {
            display: flex;
            align-items: flex-start;
            padding: 12px 15px;
            border-bottom: 1px solid #eee;
            cursor: pointer;
        }

        .message-item.active-message {
            background-color: #f7f7f7;
            border-left: 3px solid #058864;
            padding-left: 12px;
        }

        .profile-icon {
            margin-right: 10px;
            flex-shrink: 0;
        }

        .icon-cirle {
            width: 48px;
            height: 48px;
            border-radius: 50%;
            object-fit: cover;
        }

        .message-info {
            flex-grow: 1;
            overflow: hidden;
            line-height: 1.2;
        }

        .sender-name {
            font-weight: bold;
            margin: 0;
            font-size: 14px;
        }

        .sponsored-tag {
            color: #0073b1; 
            font-size: 12px;
            margin: 1px 0;
        }

        .message-preview {
            color: #555;
            white-space: nowrap;
            overflow: hidden;
            text-overflow: ellipsis;
            margin: 0;
            font-size: 13px;
        }

        .message-date {
            font-size: 11px;
            color: #888;
            margin-left: 10px;
            flex-shrink: 0;
        }
        .detail-header {
            border-bottom: 1px solid #eee;
            padding-bottom: 15px;
            margin-bottom: 15px;
        }

        .detail-sender {
            font-size: 1.2rem;
            font-weight: bold;
            margin: 0;
        }

        .detail-sponsored {
            color: #888;
            font-size: 0.85rem;
        }

        .detail-content p {
            font-size: 15px;
            line-height: 1.4;
        }

        .join-button {
            background-color: #0073b1; 
            color: white;
            border: none;
            padding: 8px 20px;
            border-radius: 20px;
            cursor: pointer;
            margin-top: 10px;
            font-weight: bold;
        }

        .detail-footer {
            border-top: 1px solid #eee;
            padding-top: 15px;
            margin-top: 20px;
        }

        .footer-text {
            font-weight: bold;
            margin: 5px 0;
            font-size: 14px;
        }

        .footer-message {
            font-size: 14px;
            color: #333;
        }

    </style>
</head>
<body>

<div class="inbox-container">
    <div class="inbox-header">
        <h2>Mensajes</h2>
        <div class="search-box"> <input type="text" placeholder="Buscar mensajes"> 
        </div>  
    </div>

    <div class="inbox-tabs"> <button class="tab-button active">Prioritarios</button> <button class="tab-button">Empleos</button> 
        <button class="tab-button">No leídos</button>
        <button class="tab-button">Mis contactos</button>
        <button class="tab-button">Mensajes InMail</button> <button class="tab-button">Marcados</button>
    </div>

    <div class="content-split">
        <div class="message-list-panel">
            
            <div class="message-item sponsored active-message">
                <div class="profile-icon">
                    <img src="icono_opportunitaly.png" alt="O" class="icon-cirle"> </div>
                <div class="message-info">
                    <p class="sender-name">Opportunitaly</p> <p class="sponsored-tag">Sponsored</p>
                    <p class="message-preview">Drive your business growth with Italian...</p> </div>
                <span class="message-date">18 oct</span> </div>
            
            <div class="message-item">
                <div class="profile-icon">
                    <img src="foto_kristen.png" alt="KJ" class="icon-cirle">
                </div>
                <div class="message-info">
                    <p class="sender-name">Kristen J.</p>
                    <p class="message-preview">Oferta de LinkedIn Hola MANUELA: ¿Sabías que más...</p>
                </div>
                <span class="message-date">13 oct</span> </div>
            
        </div>
        
        <div class="message-detail-panel">
            <div class="detail-header">
                <p class="detail-sender">Opportunitaly</p>
                <p class="detail-sponsored">Patrocinado</p>
            </div>
            <div class="detail-content">
                <p>Drive your business growth with Italian excellence</p>
                <button class="join-button">Join the programme</button>
            </div>
            <div class="detail-footer">
                <p class="footer-text">Opportunitaly</p>
                <p class="footer-message">Hello MANUELA, are you a professional buyer looking to...</p>
            </div>
        </div>

    </div>
</div>

</body>
</html>