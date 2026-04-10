<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>Receipt Voucher</title>
  <style>
    body {
      font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
      margin: 0;
      padding: 30px;
      background-color: #f5f7fa;
    }
    .voucher-container {
      max-width: 700px;
      margin: auto;
      background: #fff;
      padding: 30px;
      border-radius: 10px;
      box-shadow: 0 0 10px rgba(0,0,0,0.1);
    }
    .header {
      display: flex;
      align-items: center;
      justify-content: space-between;
      border-bottom: 2px solid #ddd;
      padding-bottom: 20px;
      margin-bottom: 30px;
    }
    .logo img {
      max-height: 120px;
    }
    .company-details {
      text-align: right;
    }
    .company-details h2 {
      margin: 0;
      color: #333;
    }
    .company-details p {
      margin: 3px 0;
      font-size: 14px;
      color: #555;
    }
    .section-title {
      font-weight: bold;
      margin-top: 20px;
      margin-bottom: 10px;
      color: #333;
      border-bottom: 1px solid #ddd;
      padding-bottom: 5px;
    }
    table {
      width: 100%;
      border-collapse: collapse;
      margin-top: 10px;
    }
    td, th {
      padding: 10px;
      border: 1px solid #ccc;
      font-size: 14px;
    }
    .footer {
      margin-top: 40px;
      display: flex;
      justify-content: space-between;
      font-size: 14px;
      color: #666;
    }
    .signature {
      margin-top: 60px;
    }
  </style>
</head>
<body>

<div class="voucher-container">
  <div class="header">
    <div class="logo">
      <img src="{{ asset('eislogo.jpg') }}" alt="Company Logo">
    </div>
    <div class="company-details">
      <h2>Extensive IT Services (SMC Pvt. Ltd.)</h2>
      <p>Office No. TF-240, Third Floor</p>
      <p>Deans Trade Centre, Peshawar</p>
      <p>NTN: H101724</p>
      <p>Phone: +92 303 0641115</p>
      <p>Email: xtbooks.sales@eits.ae</p>
    </div>
  </div>

  <div>
    <h3 class="section-title">Receipt Voucher</h3>
    <table>
      <tr>
        <th>Voucher No</th>
        <td>{{ $voucher->voucher_no }}</td>
        <th>Date</th>
        <td>{{ date('d-m-Y', strtotime($voucher->date)) }}</td>
      </tr>
      <tr>
        <th>Received From</th>
        <td colspan="3">{{ $voucher->details[0]->customer->business_name ?? '' }}</td>
      </tr>
      <tr>
        <th>Amount</th>
        <td colspan="3">{{ $voucher->total_amount }}</td>
      </tr>
      <tr>
        <th>Payment Mode</th>
        <td>{{ $voucher->type }}</td>
        <th>Reference</th>
        <td>{{ $voucher->reference_no }}</td>
      </tr>
      <tr>
        <th>Purpose / Remarks</th>
        <td colspan="3">{{ $voucher->narration }}</td>
      </tr>
    </table>
  </div>

  {{-- <div class="footer">
    <div>
      <div class="signature">_______________________</div>
      <div>Received By</div>
    </div>
    <div>
      <div class="signature">_______________________</div>
      <div>Authorized Signatory</div>
    </div>
  </div>
</div> --}}

</body>
</html>
