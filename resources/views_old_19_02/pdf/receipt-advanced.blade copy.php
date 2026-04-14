<!DOCTYPE html>
<html>
<head>
<meta charset="utf-8">
</head>

<body style="
margin:0;
padding:0;
font-family:DejaVu Sans, sans-serif;
font-size:12px;
color:#8b0000;
">

<!-- FULL PAGE TABLE -->
<table width="100%" height="100%" cellpadding="0" cellspacing="0"
style="border-collapse:collapse; table-layout:fixed;">

<!-- ================= TOP RECEIPTS ================= -->
<tr style="height:48%;">
<td style="padding:12px;">

<table width="100%" cellpadding="6" cellspacing="0"
style="border-collapse:collapse; table-layout:fixed;">
<tr>

<!-- @for($c=1;$c<=2;$c++) -->
<td width="50%" valign="top"
style="
border:2px solid #8b0000;
padding:8px;
background-image:url('{{ $logo }}');
background-repeat:no-repeat;
background-position:center;
background-size:260px;
">

<!-- HEADER -->
<table width="100%">
<tr>
<td width="18%" align="center">
<img src="{{ $logo }}" width="70">
</td>
<td width="82%" align="center">
<div style="font-size:18px; font-weight:bold;">
New Kalindi Public School
</div>
<div>J-36, Saurabh Vihar, Badarpur, New Delhi - 110044</div>
<div>Mob: 9891054268</div>
</td>
</tr>
</table>

<hr style="border:1px solid #8b0000; margin:6px 0;">

<div style="text-align:center; font-weight:bold;">
Fees Receipt ({{ $c==1 ? 'School Copy' : 'Student Copy' }})
</div>

<hr style="border:1px solid #8b0000; margin:6px 0;">

<!-- STUDENT INFO -->
<table width="100%" cellpadding="4">
<tr>
<td width="60%">SR No: {{ $sr_no }}</td>
<td width="40%">Receipt: {{ $receipt_no }}</td>
</tr>
<tr>
<td>Name: {{ $name }}</td>
<td>Class: {{ $class }}</td>
</tr>
<tr>
<td>Father: {{ $father }}</td>
<td>Date: {{ $date }}</td>
</tr>
<tr>
<td colspan="2">Address: {{ $address }}</td>
</tr>
</table>

<!-- FEES -->
<table width="100%" border="1" cellpadding="6" cellspacing="0"
style="border-collapse:collapse; margin-top:8px;">
<tr style="font-weight:bold; text-align:center;">
<td width="10%">S.No</td>
<td width="65%">Particulars</td>
<td width="25%">Amount</td>
</tr>

@foreach($fees as $i=>$fee)
<tr>
<td align="center">{{ $i+1 }}</td>
<td>{{ $fee['title'] }}</td>
<td align="right">{{ $fee['amount'] }}</td>
</tr>
@endforeach
</table>

<!-- TOTAL -->
<table width="100%" cellpadding="5" style="margin-top:6px;">
<tr>
<td width="60%">Payment: {{ $payment_mode }}</td>
<td width="40%" align="right"><b>Total: {{ $total }}</b></td>
</tr>
<tr>
<td colspan="2">In words: {{ $amount_words }}</td>
</tr>
</table>

<br>

<table width="100%">
<tr>
<td>Date: {{ $print_date }}</td>
<td align="right">Authorised Signatory</td>
</tr>
</table>

</td>
@endfor

</tr>
</table>

</td>
</tr>

<!-- ================= CENTER CUT LINE ================= -->
<tr style="height:4%;">
<td align="center"
style="
border-top:2px dashed #8b0000;
border-bottom:2px dashed #8b0000;
font-size:11px;
font-weight:bold;
">
✂ CUT HERE
</td>
</tr>

<!-- ================= BOTTOM SPACE ================= -->
<tr style="height:48%;">
<td></td>
</tr>

</table>

</body>
</html>
