<!DOCTYPE html PUBLIC "-//W3C//DTD XHTML 1.0 Transitional//EN" "https://www.w3.org/TR/xhtml1/DTD/xhtml1-transitional.dtd">
<html xmlns="https://www.w3.org/1999/xhtml">
<head>
  <title>Email</title>
  <meta http–equiv="Content-Type" content="text/html; charset=UTF-8" />
  <meta http–equiv="X-UA-Compatible" content="IE=edge" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <style>
    html, body {
      font: 12.6pt "Tahoma", "Helvetica", "Arial", sans-serif;
    }
    body {
      margin: 0;
      padding: 0;
    }
    div.wrapper {
      width: 600px;
      margin: 0 auto;
    }
    table {
      width: 600px;
    }
    table .header {
      height: 50px;
      background-color: #0A7F01;
      color: #ffffff;
    }

    table .header th {
      padding: 12px;
    }

    table .footer {
      /* background-color: #222222; */
      color: #555555;
    }

    table .footer td {
      border-top: 1px solid #222222;
      padding: 12px;
    }

    table .footer td .notice {
      font-size: 10pt;
    }

    table .footer td .copyright {
      font-size: 11pt;
    }

    @media screen and (max-width: 599px) {
      div.wrapper {
        width: 100%;
      }
      table {
        width: 100%;
      }
    }
  </style>
</head>
<body>
  <div class="wrapper">
    <table>
      <thead>
        <tr class="header">
          <th>
            BalanceCloud
          </th>
        </tr>
      </thead>
      <tbody>
        <tr>
          <td>
  @yield('content')
          </td>
        </tr>
      </tbody>
      <tfoot>
        <tr class="footer">
          <td>
            <p class="notice">
              This message has been sent to you because you have been signed up as a BalanceCloud user. If you feel you have received this email in error, please <a href="mailto:info@balancecloud.app">let us know</a> and your account till be deleted.
            </p>
            </div>
          </td>
        </tr>
      </tfoot>
    </table>
  </div>
</body>
</html>
