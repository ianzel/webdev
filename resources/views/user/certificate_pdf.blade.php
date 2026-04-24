<!DOCTYPE html>
<html>
<head>
  <meta charset="utf-8">
  <style>
    @page { size: A4 landscape; margin: 0; }

    html, body {
      margin: 0;
      padding: 0;
      background: #ffffff;
      font-family: DejaVu Sans, sans-serif;
    }

    /* A4 landscape exact size for Dompdf */
    .page {
      width: 842pt;
      height: 595pt;
      margin: 0;
      padding: 0;
      position: relative;
      overflow: hidden; /* prevents page 2 */
    }

    /* Outer margin area */
    .pad {
      position: absolute;
      left: 28pt;
      right: 28pt;
      top: 28pt;
      bottom: 28pt;
    }

    /* Border frame */
    .frame {
      position: absolute;
      left: 0; right: 0; top: 0; bottom: 0;
      border: 6pt solid #6c4cf5;
      padding: 44pt 50pt;
      box-sizing: border-box;
      text-align: center;
    }

    .title {
      font-size: 26pt;
      font-weight: 900;
      letter-spacing: 0.8pt;
      margin-top: 10pt;
      margin-bottom: 6pt;
    }

    .subtitle {
      font-size: 11pt;
      color: #444;
      margin: 0 0 26pt 0;
    }

    .name {
      font-size: 34pt;
      font-weight: 900;
      margin: 0 0 10pt 0;
    }

    .rule {
      width: 420pt;
      border-top: 1pt solid #cfc7ff;
      margin: 0 auto 18pt auto;
    }

    .desc {
      width: 78%;
      margin: 0 auto;
      font-size: 12pt;
      line-height: 1.7;
      color: #222;
    }

    /* Footer pinned INSIDE the frame */
    .footer {
      position: absolute;
      left: 50pt;
      right: 50pt;
      bottom: 44pt; /* moved up so bottom bar is visible */
      font-size: 11pt;
      color: #222;
      z-index: 10;
    }

    table.footer-table {
      width: 100%;
      border-collapse: collapse;
      table-layout: fixed;
    }

    td.left {
      width: 50%;
      text-align: left;
      vertical-align: bottom;
    }

    td.right {
      width: 50%;
      text-align: right;
      vertical-align: bottom;
    }

    .sigline {
      width: 240pt;
      border-top: 1pt solid #777;
      margin-left: auto;
      margin-bottom: 6pt;
    }

    .small {
      font-size: 10pt;
      color: #666;
    }

    /* ✅ Real bottom border (solid bar) so Dompdf always draws it */
    .bottom-border{
      position: absolute;
      left: 12pt;
      right: 12pt;
      bottom: 12pt;
      height: 6pt;
      background: #6c4cf5;
      z-index: 5;
    }
  </style>
</head>

<body>
  <div class="page">
    <div class="pad">
      <div class="frame">

        <div class="title">{{ $cert->title }}</div>
        <div class="subtitle">This certificate is proudly presented to</div>

        <div class="name">{{ $volunteer->name }}</div>
        <div class="rule"></div>

        <div class="desc">
          In recognition of completing <strong>{{ $cert->completed_tasks }}</strong> volunteer task(s)
          with a total of <strong>{{ number_format((float)$cert->hours_total, 2) }}</strong> hour(s) served.
          <br><br>
          Issued on <strong>{{ optional($cert->issued_at)->format('F d, Y') }}</strong>.
        </div>

        <div class="footer">
          <table class="footer-table">
            <tr>
              <td class="left">
                <strong>Certificate No:</strong> {{ $cert->certificate_no }}<br>
                <span class="small">System-generated</span>
              </td>
              <td class="right">
                <div class="sigline"></div>
                <strong>Authorized Signature</strong>
              </td>
            </tr>
          </table>
        </div>

        <!-- ✅ Bottom border bar -->
        <div class="bottom-border"></div>

      </div>
    </div>
  </div>
</body>
</html>
