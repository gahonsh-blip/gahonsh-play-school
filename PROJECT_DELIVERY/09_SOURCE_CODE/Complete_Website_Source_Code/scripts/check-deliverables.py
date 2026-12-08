import json
import re
from pathlib import Path

from pypdf import PdfReader


ROOT = Path(__file__).resolve().parents[1]
MANIFEST = ROOT / "documentation" / "editable-source" / "manifest.json"
DELIVERY_MANIFEST = ROOT / "PROJECT_DELIVERY" / "documentation-manifest.json"
FORBIDDEN_FULL_NCF = re.compile(r"NCF[_ -]?for[_ -]?Foundational[_ -]?Stage.*\.pdf$", re.I)


def verify_documents(docs, html_path):
    text_checked = 0
    for doc in docs:
        pdf_path = ROOT / doc["folder"] / f'{doc["file"]}.pdf'
        source_path = html_path(doc)
        assert pdf_path.is_file(), f"Missing PDF: {pdf_path}"
        assert source_path.is_file(), f"Missing editable source: {source_path}"

        reader = PdfReader(str(pdf_path))
        assert reader.pages, f"PDF has no pages: {pdf_path}"
        text = "\n".join(page.extract_text() or "" for page in reader.pages)
        assert len(text.strip()) >= 100, f"PDF text extraction is empty: {pdf_path}"

        if doc["language"] == "hi":
            devanagari = sum("\u0900" <= char <= "\u097f" for char in text)
            assert devanagari >= 40, f"Expected Hindi glyphs in {pdf_path.name}, found {devanagari}"

        text_checked += 1
    return text_checked


def main():
    source_docs = json.loads(MANIFEST.read_text(encoding="utf-8"))
    delivery_docs = json.loads(DELIVERY_MANIFEST.read_text(encoding="utf-8"))
    assert len(source_docs) == 22, f"Expected 22 source PDFs, found {len(source_docs)}"
    assert len(delivery_docs) == 15, f"Expected 15 supplemental PDFs, found {len(delivery_docs)}"

    text_checked = verify_documents(
        source_docs,
        lambda doc: ROOT / "documentation" / "editable-source" / f'{doc["file"]}.html',
    )
    text_checked += verify_documents(
        delivery_docs,
        lambda doc: ROOT / doc["folder"] / f'{doc["file"]}.html',
    )

    admission_docx = ROOT / "PROJECT_DELIVERY" / "05_ADMISSION_FORMS" / "Editable_Admission_Form.docx"
    assert admission_docx.is_file(), f"Missing editable admission DOCX: {admission_docx}"
    with admission_docx.open("rb") as document_file:
        assert document_file.read(4) == b"PK\x03\x04", "Admission DOCX is not a valid ZIP-based Office document."

    for path in ROOT.rglob("*.pdf"):
        assert not FORBIDDEN_FULL_NCF.match(path.name), f"Full NCERT NCF PDF must not be included: {path}"

    print(f"Verified {text_checked} PDFs, editable sources, Hindi glyphs and admission DOCX.")


if __name__ == "__main__":
    main()
