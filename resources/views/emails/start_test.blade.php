<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Invitation au Test</title>
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }
        
        body {
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            background-color: #f5f5f5;
            color: #333;
        }
        
        .email-container {
            max-width: 600px;
            margin: 0 auto;
            background-color: #ffffff;
            border-radius: 8px;
            overflow: hidden;
            box-shadow: 0 2px 8px rgba(0, 0, 0, 0.1);
        }
        
        /* Header */
        .email-header {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            color: #ffffff;
            padding: 40px 30px;
            text-align: center;
        }
        
        .email-header h1 {
            font-size: 28px;
            font-weight: 600;
            margin-bottom: 8px;
        }
        
        .email-header p {
            font-size: 14px;
            opacity: 0.9;
        }
        
        /* Content */
        .email-content {
            padding: 40px 30px;
        }
        
        .greeting {
            font-size: 16px;
            color: #333;
            margin-bottom: 24px;
            line-height: 1.6;
        }
        
        .greeting strong {
            color: #667eea;
        }
        
        /* Info Box */
        .info-box {
            background-color: #f8f9ff;
            border-left: 4px solid #667eea;
            padding: 16px;
            margin: 24px 0;
            border-radius: 4px;
        }
        
        .info-box p {
            font-size: 14px;
            color: #555;
            margin: 8px 0;
            line-height: 1.6;
        }
        
        .test-name {
            font-size: 18px;
            font-weight: 600;
            color: #667eea;
            margin: 12px 0;
        }
        
        .scheduled-time {
            font-size: 16px;
            color: #764ba2;
            font-weight: 500;
        }
        
        /* CTA Button */
        .cta-section {
            text-align: center;
            margin: 32px 0;
        }
        
        .cta-button {
            display: inline-block;
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            color: #ffffff;
            padding: 14px 40px;
            text-decoration: none;
            border-radius: 6px;
            font-weight: 600;
            font-size: 16px;
            transition: transform 0.2s, box-shadow 0.2s;
            box-shadow: 0 4px 12px rgba(102, 126, 234, 0.4);
        }
        
        .cta-button:hover {
            transform: translateY(-2px);
            box-shadow: 0 6px 16px rgba(102, 126, 234, 0.6);
        }
        
        /* Warning Box */
        .warning-box {
            background-color: #fff8e1;
            border-left: 4px solid #ffc107;
            padding: 16px;
            margin: 24px 0;
            border-radius: 4px;
        }
        
        .warning-box p {
            font-size: 13px;
            color: #856404;
            margin: 0;
            line-height: 1.6;
        }
        
        .warning-icon {
            display: inline-block;
            margin-right: 8px;
        }
        
        /* Key Points */
        .key-points {
            margin: 24px 0;
            font-size: 14px;
            color: #555;
        }
        
        .key-points ul {
            list-style: none;
            margin-left: 0;
        }
        
        .key-points li {
            padding: 8px 0;
            padding-left: 24px;
            position: relative;
            line-height: 1.6;
        }
        
        .key-points li:before {
            content: "✓";
            position: absolute;
            left: 0;
            color: #667eea;
            font-weight: bold;
        }
        
        /* Footer */
        .email-footer {
            background-color: #f8f9fa;
            padding: 24px 30px;
            border-top: 1px solid #e0e0e0;
            text-align: center;
            font-size: 12px;
            color: #999;
        }
        
        .footer-text {
            margin: 8px 0;
            line-height: 1.6;
        }
        
        /* Responsive */
        @media only screen and (max-width: 600px) {
            .email-container {
                border-radius: 0;
            }
            
            .email-header {
                padding: 30px 20px;
            }
            
            .email-header h1 {
                font-size: 24px;
            }
            
            .email-content {
                padding: 24px 20px;
            }
            
            .email-footer {
                padding: 16px 20px;
            }
            
            .cta-button {
                display: block;
                width: 100%;
            }
        }
    </style>
</head>
<body>
    <div class="email-container">
        <!-- Header -->
        <div class="email-header">
            <h1>🎯 Test d'Évaluation</h1>
            <p>Votre invitation a été envoyée</p>
        </div>
        
        <!-- Content -->
        <div class="email-content">
            <div class="greeting">
                Bonjour <strong>{{ $assignment->candidate->prenom }}</strong>,
            </div>
            
            <p style="font-size: 14px; color: #555; line-height: 1.6; margin-bottom: 16px;">
                Vous êtes invité à participer à un test d'évaluation. Veuillez consulter les détails ci-dessous.
            </p>
            
            <!-- Info Box -->
            <div class="info-box">
                <p style="margin: 0; font-size: 13px; color: #999;">Détails du test</p>
                <div class="test-name">{{ $assignment->test->name }}</div>
                <p style="margin: 8px 0; font-size: 13px; color: #666;">
                    <strong>Date et heure :</strong><br>
                    <span class="scheduled-time">{{ $assignment->scheduled_at->format('d/m/Y \à H:i') }}</span>
                </p>
            </div>
            
            <!-- Key Points -->
            <div class="key-points">
                <ul>
                    <li>{{ $assignment->test->minutes }} minutes pour compléter le test</li>
                    {{-- <li>{{ $assignment->test->questions->count() }} questions à choix multiples</li> --}}
                    <li>Résultat instantané à la fin du test</li>
                </ul>
            </div>
            
            <!-- CTA Button -->
            <div class="cta-section">
                <a href="{{ url('/test/'.$assignment->token) }}" class="cta-button">
                    Accéder au Test
                </a>
            </div>
            
            <!-- Warning Box -->
            <div class="warning-box">
                <p>
                    <span class="warning-icon">⚠️</span>
                    <strong>Attention :</strong> Le lien d'accès sera actif uniquement à partir de {{ $assignment->scheduled_at->format('H:i') }} le {{ $assignment->scheduled_at->format('d/m/Y') }}.
                </p>
            </div>
            
            <p style="font-size: 14px; color: #666; line-height: 1.6; margin-top: 24px;">
                Si vous avez des questions ou des problèmes d'accès, n'hésitez pas à contacter l'administrateur du test.
            </p>
            
            <p style="font-size: 14px; color: #666; margin-top: 24px;">
                Bonne chance! 💪
            </p>
        </div>
        
        <!-- Footer -->
        <div class="email-footer">
            <div class="footer-text">
                © 2026 Quiz Application. Tous droits réservés.
            </div>
            <div class="footer-text">
                Ce message a été envoyé automatiquement. Veuillez ne pas répondre à cet email.
            </div>
        </div>
    </div>
</body>
</html>
