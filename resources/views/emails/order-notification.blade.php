<!DOCTYPE html>
<html>
<head>
    <title>{{ $emailSubject ?? 'Nouvelle commande' }}</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.4/css/all.min.css">
    <style>
        body { font-family: Arial, sans-serif; line-height: 1.6; color: #333; }
        .container { max-width: 600px; margin: 0 auto; padding: 20px; }
        .header { background-color: #f8f9fa; padding: 20px; text-align: center; border-radius: 5px 5px 0 0; }
        .content { padding: 20px; background: white; }
        .footer { margin-top: 20px; padding: 20px; background-color: #f8f9fa; text-align: center; border-radius: 0 0 5px 5px; }
        table { width: 100%; border-collapse: collapse; margin: 20px 0; }
        th, td { padding: 12px; text-align: left; border-bottom: 1px solid #ddd; }
        .total-row { font-weight: bold; background-color: #f1f1f1; }
        .whatsapp-btn {
            display: inline-block;
            background-color: #25D366;
            color: white !important;
            padding: 12px 20px;
            text-decoration: none;
            border-radius: 5px;
            margin: 15px 0;
            font-weight: bold;
        }
        .divider { border-top: 1px solid #eee; margin: 20px 0; }
    </style>
</head>
<body>
    <div class="container">
        <div class="header">
            <h1>{{ $emailSubject ?? 'Nouvelle commande reçue' }}</h1>
        </div>

        <div class="content">
            <h2>Informations client</h2>
            <p><strong>Nom :</strong> {{ $name }}</p>
            <p><strong>Téléphone :</strong> {{ $phone }}</p>
            <p><strong>Email :</strong> {{ $email }}</p>

            <div class="divider"></div>

            <h2>Détails de la commande</h2>
            <table>
                <thead>
                    <tr>
                        <th>Produit</th>
                        <th>Quantité</th>
                        <th>Prix unitaire</th>
                        <th>Total</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($items as $item)
                    <tr>
                        <td>{{ $item['name'] }}</td>
                        <td>{{ $item['quantity'] }}</td>
                        <td>{{ number_format($item['price'], 2) }} €</td>
                        <td>{{ number_format($item['total'], 2) }} €</td>
                    </tr>
                    @endforeach
                    <tr class="total-row">
                        <td colspan="3"><strong>Total</strong></td>
                        <td><strong>{{ number_format($total, 2) }} €</strong></td>
                    </tr>
                </tbody>
            </table>
        </div>

        <div class="footer">
            <h3>Contacter le client</h3>
            <a href="{{ $whatsappLink }}" class="whatsapp-btn">
                <i class="fab fa-whatsapp"></i> Ouvrir sur WhatsApp
            </a>
            <p>Ou copiez ce lien :<br>
            <small>{{ $whatsappLink }}</small></p>
        </div>
    </div>
</body>
</html>
