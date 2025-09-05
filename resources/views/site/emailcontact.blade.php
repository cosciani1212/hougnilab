<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Nouveau Message </title>
    <style>
        body {
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            line-height: 1.6;
            color: #333;
            max-width: 600px;
            margin: 0 auto;
            background-color: #f9f9f9;
            padding: 20px;
        }
        
        .email-container {
            background: linear-gradient(135deg, #ffffff 0%, #f8f9fa 100%);
            border-radius: 12px;
            overflow: hidden;
            box-shadow: 0 5px 15px rgba(0, 0, 0, 0.08);
            border: 1px solid #eaeaea;
        }
        
        .email-header {
            background: linear-gradient(135deg, #1a3a3a 0%, #2d5f5f 100%);
            color: white;
            padding: 25px 30px;
            text-align: center;
        }
        
        .email-header h2 {
            margin: 0;
            font-size: 24px;
            font-weight: 600;
            letter-spacing: 0.5px;
        }
        
        .email-body {
            padding: 30px;
        }
        
        .info-card {
            background-color: white;
            border-radius: 10px;
            padding: 25px;
            margin-bottom: 25px;
            box-shadow: 0 3px 10px rgba(0, 0, 0, 0.05);
            border-left: 4px solid #2d5f5f;
        }
        
        .field-group {
            margin-bottom: 18px;
            padding-bottom: 18px;
            border-bottom: 1px solid #f0f0f0;
        }
        
        .field-group:last-child {
            margin-bottom: 0;
            padding-bottom: 0;
            border-bottom: none;
        }
        
        .field-label {
            font-weight: 600;
            color: #1a3a3a;
            display: block;
            margin-bottom: 5px;
            font-size: 14px;
            text-transform: uppercase;
            letter-spacing: 0.5px;
        }
        
        .field-value {
            font-size: 16px;
            color: #333;
            word-break: break-word;
        }
        
        .message-content {
            background-color: #f8f9fa;
            border-radius: 8px;
            padding: 20px;
            margin-top: 25px;
            border-left: 3px solid #ff4655;
        }
        
        .message-content .field-label {
            color: #ff4655;
        }
        
        .email-footer {
            background-color: #1a3a3a;
            color: white;
            text-align: center;
            padding: 20px;
            font-size: 14px;
        }
        
        .logo {
            text-align: center;
            margin-bottom: 20px;
        }
        
        .logo-text {
            font-size: 22px;
            font-weight: 700;
            color: #2d5f5f;
            letter-spacing: 1px;
        }
        
        @media (max-width: 600px) {
            .email-body {
                padding: 20px;
            }
            
            .info-card {
                padding: 20px;
            }
        }
    </style>
</head>
<body>
    <div class="email-container">
        <div class="email-header">
            <h2><i class="fas fa-envelope"></i> Nouveau message</h2>
        </div>
        
        <div class="email-body">
            <div class="logo">
                <div class="logo-text">HOUGNI LAB</div>
            </div>
            
            <div class="info-card">
                <div class="field-group">
                    <span class="field-label">Nom</span>
                    <div class="field-value">{{ $name }}</div>
                </div>
                
                <div class="field-group">
                    <span class="field-label">Email</span>
                    <div class="field-value">{{ $email }}</div>
                </div>
                
                <div class="field-group">
                    <span class="field-label">Téléphone</span>
                    <div class="field-value">{{ $phone }}</div>
                </div>
                
                <div class="field-group">
                    <span class="field-label">Projet</span>
                    <div class="field-value">{{ $project }}</div>
                </div>
                
                <div class="field-group">
                    <span class="field-label">Sujet</span>
                    <div class="field-value">{{ $subject }}</div>
                </div>
            </div>
            
            <div class="message-content">
                <span class="field-label">Message</span>
                <div class="field-value">{{ $content }}</div>
            </div>
        </div>
        
        <div class="email-footer">
            <p>© {{ date('Y') }} Hougni Lab. Tous droits réservés.</p>
            <p>Ce message a été envoyé via le formulaire de contact de votre site web</p>
        </div>
    </div>
</body>
</html>