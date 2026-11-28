<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Attestation de Stage</title>
    <style>
        @page {
            size: A4;
            margin: 10mm;
        }

        body {
            font-family: 'Times New Roman', Times, serif;
            margin: 0;
            padding: 0;
            background: #fff;
            color: #000;
            font-size: 13pt;
            line-height: 1.8;
        }

        .page-container {
            width: 210mm;
            height: 297mm;
            margin: 0 auto;
            padding: 12mm 15mm 12mm 25mm;
            box-sizing: border-box;
            position: relative;
            background: #fff;
            border: 2px solid #000;
            outline: 1px solid transparent;
        }


        .header-left {
            width: 33%;
            text-align: left;
            font-size: 10pt;
            line-height: 1.3;
            vertical-align: top;
            padding-bottom: 40px;
        }


        .header-right {
            width: 33%;
            text-align: right;
            font-size: 11pt;
            line-height: 1.4;
            vertical-align: top;
            direction: rtl;
        }



        /* Titre */
        .title-container {
            text-align: center;
            margin: 20px 0 60px 0;
        }

        .title-text {
            font-size: 16pt;
            font-weight: bold;
            text-decoration: underline;
            letter-spacing: 1px;
        }

        .body-text {
            text-align: justify;
            margin-bottom: 18px;
            line-height: 1.9;
        }

        .data-value {
            font-weight: bold;
        }

        .date-section {
            margin-top: 40px;
            text-align: right;
            padding-right: 30px;
        }

        .footer-doc {
            position: absolute;
            bottom: 12mm;
            left: 15mm;
            right: 15mm;
            text-align: center;
            font-size: 8.5pt;
            border-top: 1px solid #bbb;
            padding-top: 6px;
            line-height: 1.3;
            color: #333;
        }

        .fixed-print-container {
            position: fixed;
            bottom: 0;
            left: 0;
            width: 100%;
            background: rgba(255, 255, 255, 0.95);
            padding: 8px 0;
            text-align: center;
            box-shadow: 0 -2px 10px rgba(0, 0, 0, 0.05);
            z-index: 1000;
        }

        .btn-imprimer {
            background: none;
            border: none;
            color: #237a2f;
            cursor: pointer;
            font-weight: bold;
            font-size: 12pt;
            text-decoration: underline;
            padding: 5px 15px;
        }

        .btn-imprimer:hover {
            color: #1b5e24;
        }


        .logo-img {
            width: 130px;
            height: 130px;
            object-fit: contain;
            margin: -25px auto;
            display: block;
            position: relative;
            z-index: 10;
        }

        .header-table {
            width: 100%;
            border-collapse: collapse;
            border-bottom: 1.5px solid #000;
            margin-bottom: 60px;
        }

        .header-center {
            width: 34%;
            text-align: center;
            vertical-align: middle;
            position: relative;
            height: 80px;

        }

        .logo-img {
            width: 300px;
            height: auto;
            position: absolute;
            top: 53%;
            left: 50%;
            transform: translate(-50%, -45%);
            object-fit: contain;
        }

        .b1{
            margin-bottom: 80px;
            font-size: 16pt;
        }

        .sz{
            font-size: 16pt;
        }

        @media print {
        body {
            -webkit-print-color-adjust: exact;
        }
        .fixed-print-container { display: none; }
        .page-container {
            border: 2px solid #000 !important;
        }
}

    </style>
</head>
<body>

    <div class="page-container">
        <!-- Header -->
        <table class="header-table">
            <tr>
                <td class="header-left">
                    Royaume du Maroc<br>
                    Université Mohamed 1er<br>
                    Faculté des Sciences<br>
                    Oujda
                </td>
                <td class="header-center">
                    <img src="{{ asset('images/FS-Oujda-Faculte-des-Sciences-Oujda-300x140.png') }}" alt="Logo Faculté" class="logo-img">
                </td>
                <td class="header-right">
                    المملكة المغربية<br>
                    جامعة محمد الأول<br>
                    كلية العلوم<br>
                    وجدة
                </td>
            </tr>
        </table>

        <div class="title-container">
            <span class="title-text">ATTESTATION DE STAGE</span>
        </div>

        <div class="body-text">
            &nbsp;&nbsp;&nbsp;&nbsp;Le Doyen de la Faculté des Sciences d’Oujda, atteste par la présente que :
        </div>

        <div class="body-text sz" style="margin-top: 10px;">
            la stagiaire : <span class="data-value">{{ $student->prenom ?? '...........' }} {{ $student->nom ?? '...........' }}</span>.
        </div>

        <div class="body-text sz">
            @if(isset($student->cne) && $student->cne)
                C.I.N : <span class="data-value">{{ $student->cne }}</span>,
            @else
                C.I.N : <span class="data-value">----------------</span>,
            @endif

            @if(isset($student->niveau) && $student->niveau === 'Diplôme')
                Diplômé en <span class="data-value">{{ $student->filiere ?? '........................' }}</span>
            @else
                Niveau <span class="data-value">{{ $student->niveau ?? '..............' }} en {{ $student->filiere ?? '..............................' }}</span>
            @endif
            à
            <span class="data-value">{{ $student->ecole ?? '...............................' }}</span>
            , a suivi un stage de

            @php
                $dureeCalculée = '................';
                if(isset($stagiaire->date_debut) && isset($stagiaire->date_fin)) {
                    $debut = \Carbon\Carbon::parse($stagiaire->date_debut);
                    $fin = \Carbon\Carbon::parse($stagiaire->date_fin);
                    $jours = $debut->diffInDays($fin);
                    if ($jours >= 7) {
                        $semaines = round($jours / 7);
                        $dureeCalculée = $semaines . ($semaines > 1 ? ' semaines' : ' semaine');
                    } else {
                        $dureeCalculée = $jours . ($jours > 1 ? ' jours' : ' jour');
                    }
                } elseif(isset($stagiaire->duree) && $stagiaire->duree) {
                    $dureeCalculée = $stagiaire->duree;
                }
            @endphp

            <span class="data-value">{{ $dureeCalculée }}</span> au sein du Service <span class="data-value">{{ $stagiaire->serviceRelation->nom_service ?? '....................' }}</span> de la faculté du
            <span class="data-value">{{ isset($stagiaire->date_debut) ? \Carbon\Carbon::parse($stagiaire->date_debut)->format('d/m/Y') : '12/06/2026' }}</span> au <span class="data-value">{{ isset($stagiaire->date_fin) ? \Carbon\Carbon::parse($stagiaire->date_fin)->format('d/m/Y') : '12/07/2026' }}</span>.
        </div>

        <div class="body-text b1" style="margin-top: 20px;">
            &nbsp;&nbsp;&nbsp;&nbsp;Cette attestation est délivrée à l'intéressé pour servir et valoir ce que de droit.
        </div>

        <div class="date-section sz">
            Oujda le : <span class="data-value">{{ \Carbon\Carbon::now()->format('d/m/Y') }}</span>
        </div>

        <div class="footer-doc">
            Faculté des Sciences Université Mohammed Ier BV Mohammed VI BP 717 60000 Oujda Maroc,<br>
            Phone: +212 536500601/2 Fax: +212 536500603
        </div>
    </div>

    <div class="fixed-print-container">
        <button onclick="window.print()" class="btn-imprimer">Imprimer l'Attestation</button>
    </div>

</body>
</html>
