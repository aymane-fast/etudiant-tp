<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Relevé de Notes - {{ $student->nom }} {{ $student->prenom }}</title>
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }
        
        body {
            font-family: 'DejaVu Sans', Arial, sans-serif;
            font-size: 11pt;
            color: #1e293b;
            line-height: 1.6;
            padding: 20px;
        }
        
        .header {
            text-align: center;
            border-bottom: 3px solid #4f46e5;
            padding-bottom: 20px;
            margin-bottom: 30px;
        }
        
        .header h1 {
            color: #4f46e5;
            font-size: 24pt;
            font-weight: bold;
            margin-bottom: 5px;
        }
        
        .header p {
            color: #64748b;
            font-size: 10pt;
        }
        
        .doc-title {
            text-align: center;
            background: #f1f5f9;
            padding: 12px;
            margin-bottom: 25px;
            border-radius: 4px;
        }
        
        .doc-title h2 {
            color: #0f172a;
            font-size: 16pt;
            font-weight: bold;
        }
        
        .info-section {
            margin-bottom: 25px;
            background: #f8fafc;
            padding: 15px;
            border-left: 4px solid #4f46e5;
        }
        
        .info-section h3 {
            color: #4f46e5;
            font-size: 12pt;
            margin-bottom: 10px;
            text-transform: uppercase;
            letter-spacing: 0.5px;
        }
        
        .info-grid {
            display: table;
            width: 100%;
        }
        
        .info-row {
            display: table-row;
        }
        
        .info-label {
            display: table-cell;
            font-weight: bold;
            color: #475569;
            padding: 5px 15px 5px 0;
            width: 35%;
        }
        
        .info-value {
            display: table-cell;
            color: #0f172a;
            padding: 5px 0;
        }
        
        .grades-table {
            width: 100%;
            border-collapse: collapse;
            margin: 20px 0;
            background: white;
        }
        
        .grades-table thead {
            background: #4f46e5;
            color: white;
        }
        
        .grades-table th {
            padding: 12px;
            text-align: left;
            font-weight: bold;
            font-size: 11pt;
            border: 1px solid #4f46e5;
        }
        
        .grades-table td {
            padding: 10px 12px;
            border: 1px solid #e2e8f0;
        }
        
        .grades-table tbody tr:nth-child(even) {
            background: #f8fafc;
        }
        
        .grades-table tbody tr:hover {
            background: #f1f5f9;
        }
        
        .grade-pass {
            color: #059669;
            font-weight: bold;
        }
        
        .grade-fail {
            color: #dc2626;
            font-weight: bold;
        }
        
        .summary-box {
            background: linear-gradient(135deg, #4f46e5 0%, #6366f1 100%);
            color: white;
            padding: 20px;
            margin-top: 30px;
            border-radius: 8px;
            text-align: center;
        }
        
        .summary-box h3 {
            font-size: 14pt;
            margin-bottom: 15px;
            text-transform: uppercase;
            letter-spacing: 1px;
        }
        
        .summary-stats {
            display: table;
            width: 100%;
            margin-top: 10px;
        }
        
        .summary-stat {
            display: table-cell;
            text-align: center;
            padding: 10px;
        }
        
        .summary-stat-value {
            font-size: 28pt;
            font-weight: bold;
            display: block;
            margin-bottom: 5px;
        }
        
        .summary-stat-label {
            font-size: 10pt;
            opacity: 0.9;
            text-transform: uppercase;
            letter-spacing: 0.5px;
        }
        
        .mention {
            background: white;
            color: #4f46e5;
            display: inline-block;
            padding: 8px 20px;
            border-radius: 20px;
            font-weight: bold;
            font-size: 12pt;
            margin-top: 10px;
        }
        
        .footer {
            margin-top: 40px;
            padding-top: 20px;
            border-top: 2px solid #e2e8f0;
            text-align: center;
            color: #64748b;
            font-size: 9pt;
        }
        
        .no-grades {
            text-align: center;
            padding: 40px;
            background: #fef2f2;
            border: 2px dashed #dc2626;
            border-radius: 8px;
            color: #991b1b;
            margin: 20px 0;
        }
    </style>
</head>
<body>
    {{-- Header --}}
    <div class="header">
        <h1>ENSIAS</h1>
        <p>École Nationale Supérieure d'Informatique et d'Analyse des Systèmes</p>
    </div>

    {{-- Document Title --}}
    <div class="doc-title">
        <h2>RELEVÉ DE NOTES</h2>
    </div>

    {{-- Student Information --}}
    <div class="info-section">
        <h3>Informations Étudiant</h3>
        <div class="info-grid">
            <div class="info-row">
                <div class="info-label">Nom complet :</div>
                <div class="info-value">{{ $student->prenom }} {{ strtoupper($student->nom) }}</div>
            </div>
            <div class="info-row">
                <div class="info-label">Classe :</div>
                <div class="info-value">{{ $student->classe->nom ?? 'Non assigné' }}</div>
            </div>
            <div class="info-row">
                <div class="info-label">Email :</div>
                <div class="info-value">{{ $student->email }}</div>
            </div>
            <div class="info-row">
                <div class="info-label">Date d'édition :</div>
                <div class="info-value">{{ date('d/m/Y') }}</div>
            </div>
        </div>
    </div>

    {{-- Grades Table --}}
    @if($student->matieres->count() > 0)
    <table class="grades-table">
        <thead>
            <tr>
                <th style="width: 50%">Matière</th>
                <th style="width: 20%; text-align: center;">Coefficient</th>
                <th style="width: 30%; text-align: center;">Note / 20</th>
            </tr>
        </thead>
        <tbody>
            @foreach($student->matieres as $matiere)
            @php 
                $note = $matiere->pivot->note;
                $noteClass = $note !== null ? ($note >= 10 ? 'grade-pass' : 'grade-fail') : '';
            @endphp
            <tr>
                <td><strong>{{ $matiere->nom }}</strong></td>
                <td style="text-align: center;">{{ $matiere->coefficient }}</td>
                <td style="text-align: center;" class="{{ $noteClass }}">
                    <strong>{{ $note !== null ? number_format($note, 2) : '—' }}</strong>
                </td>
            </tr>
            @endforeach
        </tbody>
    </table>

    {{-- Summary Box --}}
    <div class="summary-box">
        <h3>Résultats</h3>
        <div class="summary-stats">
            <div class="summary-stat">
                <span class="summary-stat-value">{{ number_format($moyenne, 2) }}</span>
                <span class="summary-stat-label">Moyenne Générale</span>
            </div>
            <div class="summary-stat">
                <span class="summary-stat-value">{{ $student->matieres->count() }}</span>
                <span class="summary-stat-label">Matières</span>
            </div>
        </div>
        <div class="mention">{{ $mention }}</div>
    </div>
    @else
    <div class="no-grades">
        <p><strong>Aucune note disponible pour cet étudiant.</strong></p>
    </div>
    @endif

    {{-- Footer --}}
    <div class="footer">
        <p>Document généré le {{ date('d/m/Y à H:i') }} par le système de gestion ENSIAS</p>
        <p>Ce document est confidentiel et destiné uniquement à {{ $student->prenom }} {{ $student->nom }}</p>
    </div>
</body>
</html>