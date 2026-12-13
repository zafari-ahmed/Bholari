#!/usr/bin/env python3
"""Convert GB Expense Sheet xlsx (Sheet1) to CSV for SheetExpense import.

Outputs two CSVs next to the xlsx (or to --out-dir):
  ledger.csv  -> date,description,ref,debit,credit,balance
  daily.csv   -> date_or_label,amount
"""
from __future__ import print_function
import argparse
import csv
import os
import sys
from datetime import datetime, date

try:
    import openpyxl
except ImportError:
    sys.stderr.write("openpyxl required. pip install openpyxl\n")
    sys.exit(2)


def cell_date(v):
    if v is None:
        return ""
    if isinstance(v, datetime):
        return v.strftime("%Y-%m-%d")
    if isinstance(v, date):
        return v.strftime("%Y-%m-%d")
    s = str(v).strip()
    return s


def cell_num(v):
    if v is None or v == "":
        return ""
    if isinstance(v, (int, float)):
        return ("%0.2f" % float(v)).rstrip("0").rstrip(".") if float(v) != int(float(v)) else str(int(float(v)))
    try:
        return str(float(str(v).replace(",", "")))
    except Exception:
        return str(v).strip()


def main():
    ap = argparse.ArgumentParser()
    ap.add_argument("xlsx")
    ap.add_argument("--out-dir", default="")
    args = ap.parse_args()
    xlsx = os.path.abspath(args.xlsx)
    out_dir = args.out_dir or os.path.dirname(xlsx)
    if not os.path.isfile(xlsx):
        sys.stderr.write("File not found: %s\n" % xlsx)
        sys.exit(1)

    wb = openpyxl.load_workbook(xlsx, data_only=True)
    ws = wb[wb.sheetnames[0]]

    ledger_path = os.path.join(out_dir, "sheet_expense_ledger.csv")
    daily_path = os.path.join(out_dir, "sheet_expense_daily.csv")

    with open(ledger_path, "w", newline="", encoding="utf-8") as lf, open(
        daily_path, "w", newline="", encoding="utf-8"
    ) as df:
        lw = csv.writer(lf)
        dw = csv.writer(df)
        lw.writerow(["date", "description", "ref", "debit", "credit", "balance"])
        dw.writerow(["date_or_label", "amount"])

        ledger_n = daily_n = 0
        for r in range(8, ws.max_row + 1):
            a = ws.cell(r, 1).value
            b = ws.cell(r, 2).value
            c = ws.cell(r, 3).value
            d = ws.cell(r, 4).value
            e = ws.cell(r, 5).value
            f = ws.cell(r, 6).value
            h = ws.cell(r, 8).value
            i = ws.cell(r, 9).value

            has_main = a is not None or (b is not None and str(b).strip() != "")
            if has_main:
                desc = "" if b is None else str(b).strip()
                ref = "" if c is None else str(c).strip()
                lw.writerow(
                    [
                        cell_date(a),
                        desc,
                        ref,
                        cell_num(d),
                        cell_num(e),
                        cell_num(f),
                    ]
                )
                ledger_n += 1

            if h is not None or i is not None:
                dw.writerow([cell_date(h) if h is not None else "", cell_num(i)])
                daily_n += 1

    print("OK ledger=%d daily=%d" % (ledger_n, daily_n))
    print(ledger_path)
    print(daily_path)


if __name__ == "__main__":
    main()
