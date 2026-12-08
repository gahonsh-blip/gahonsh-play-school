import json
import os
import shutil
import sys
from pathlib import Path
from xml.sax.saxutils import escape

from reportlab.lib import colors
from reportlab.lib.enums import TA_LEFT
from reportlab.lib.pagesizes import A4
from reportlab.lib.styles import ParagraphStyle
from reportlab.pdfbase import pdfmetrics
from reportlab.pdfbase.ttfonts import TTFont
from reportlab.platypus import (
    Image,
    KeepTogether,
    PageBreak,
    Paragraph,
    SimpleDocTemplate,
    Spacer,
    Table,
    TableStyle,
)


ROOT = Path(__file__).resolve().parents[1]
SOURCE = ROOT / "documentation" / "editable-source" / "manifest.json"
DELIVERY_SOURCE = ROOT / "scripts" / "project-delivery-docs.json"
THEME_DOWNLOADS = ROOT / "website" / "wordpress-theme" / "downloads"
LOGO_PATH = ROOT / "website" / "wordpress-theme" / "assets" / "brand" / "gahonsh-logo-512.png"
FONT_PATH = Path(os.environ.get("GAHONSH_HINDI_FONT", r"C:\Windows\Fonts\Nirmala.ttc"))
FONT_REGULAR = "GahonshRegular"
FONT_BOLD = "GahonshBold"
INK = colors.HexColor("#233a32")
GREEN = colors.HexColor("#245c4b")
DEEP_GREEN = colors.HexColor("#174636")
MINT = colors.HexColor("#e9f4ed")
LINE = colors.HexColor("#cfddd3")
MUTED = colors.HexColor("#62726c")
WHITE = colors.white


def register_fonts():
    if not FONT_PATH.exists():
        raise FileNotFoundError(
            "Nirmala UI font collection was not found. Set GAHONSH_HINDI_FONT "
            "to an installed Devanagari TrueType font file."
        )
    pdfmetrics.registerFont(
        TTFont(FONT_REGULAR, str(FONT_PATH), subfontIndex=0, shapable=True)
    )
    pdfmetrics.registerFont(
        TTFont(FONT_BOLD, str(FONT_PATH), subfontIndex=1, shapable=True)
    )
    pdfmetrics.registerFontFamily(
        FONT_REGULAR,
        normal=FONT_REGULAR,
        bold=FONT_BOLD,
        italic=FONT_REGULAR,
        boldItalic=FONT_BOLD,
    )


def styles_for(language):
    base = dict(shaping=1, fontName=FONT_REGULAR, textColor=INK, splitLongWords=1)
    def style(name, **overrides):
        return ParagraphStyle(name, **{**base, **overrides})

    return {
        "brand": style(
            "Brand", fontName=FONT_BOLD, fontSize=8.5, leading=13,
            textColor=GREEN, spaceAfter=5,
        ),
        "title": style(
            "Title", fontName=FONT_BOLD, fontSize=21, leading=28,
            textColor=DEEP_GREEN, spaceAfter=5,
        ),
        "subtitle": style(
            "Subtitle", fontSize=9.5, leading=15, textColor=MUTED, spaceAfter=10,
        ),
        "heading": style(
            "Heading", fontName=FONT_BOLD, fontSize=12.3, leading=18,
            textColor=GREEN, spaceBefore=13, spaceAfter=5, keepWithNext=True,
        ),
        "body": style("Body", fontSize=9.4, leading=15, spaceAfter=6),
        "bullet": style(
            "Bullet", fontSize=9.2, leading=14.5, leftIndent=13,
            firstLineIndent=-9, spaceAfter=4,
        ),
        "table_header": style(
            "TableHeader", fontName=FONT_BOLD, fontSize=8.2, leading=12,
            textColor=DEEP_GREEN,
        ),
        "table_cell": style("TableCell", fontSize=8, leading=12),
        "footer": style(
            "Footer", fontSize=7.5, leading=10, textColor=MUTED,
            alignment=TA_LEFT,
        ),
    }


def footer_for(doc):
    language = doc.get("language", "en")

    def draw(canvas, current_doc):
        canvas.saveState()
        canvas.setStrokeColor(LINE)
        canvas.setLineWidth(0.5)
        canvas.line(16 * 2.8346, 14 * 2.8346, A4[0] - 16 * 2.8346, 14 * 2.8346)
        canvas.setFont(FONT_REGULAR, 7.5)
        canvas.setFillColor(MUTED)
        label = "पृष्ठ" if language == "hi" else "Page"
        canvas.drawString(16 * 2.8346, 9 * 2.8346, f"GAHONSH · {label} {current_doc.page}")
        canvas.drawRightString(
            A4[0] - 16 * 2.8346,
            9 * 2.8346,
            "6 दिसंबर 2026" if language == "hi" else "6 December 2026",
        )
        canvas.restoreState()

    return draw


def section_flowables(section, styles):
    result = [Paragraph(escape(section["heading"]), styles["heading"])]

    for paragraph in section.get("paragraphs", []):
        result.append(Paragraph(escape(paragraph), styles["body"]))

    for item in section.get("bullets", []):
        result.append(Paragraph("• " + escape(item), styles["bullet"]))

    table_data = section.get("table")
    if table_data:
        rows = [[Paragraph(escape(cell), styles["table_header"]) for cell in table_data["headers"]]]
        for row in table_data["rows"]:
            rows.append([Paragraph(escape(cell), styles["table_cell"]) for cell in row])
        available_width = A4[0] - 32 * 2.8346
        columns = len(table_data["headers"])
        if columns == 3:
            widths = [available_width * .24, available_width * .54, available_width * .22]
        else:
            widths = [available_width / columns] * columns
        table = Table(rows, colWidths=widths, repeatRows=1, hAlign="LEFT")
        table.setStyle(TableStyle([
            ("BACKGROUND", (0, 0), (-1, 0), MINT),
            ("TEXTCOLOR", (0, 0), (-1, 0), DEEP_GREEN),
            ("GRID", (0, 0), (-1, -1), 0.45, LINE),
            ("VALIGN", (0, 0), (-1, -1), "TOP"),
            ("LEFTPADDING", (0, 0), (-1, -1), 6),
            ("RIGHTPADDING", (0, 0), (-1, -1), 6),
            ("TOPPADDING", (0, 0), (-1, -1), 5),
            ("BOTTOMPADDING", (0, 0), (-1, -1), 5),
        ]))
        result.extend([Spacer(1, 3), table, Spacer(1, 6)])

    for label, url in section.get("links", []):
        safe_label = escape(label)
        safe_url = escape(url, {'"': "&quot;"})
        result.append(
            Paragraph(
                f'<link href="{safe_url}" color="#174636"><u>{safe_label}</u></link>',
                styles["body"],
            )
        )
        result.append(Paragraph(escape(url), styles["footer"]))

    return result


def render_document(doc):
    output_dir = ROOT / doc["folder"]
    output_dir.mkdir(parents=True, exist_ok=True)
    output = output_dir / f'{doc["file"]}.pdf'
    styles = styles_for(doc.get("language", "en"))
    story = [
        Image(str(LOGO_PATH), width=18 * 2.8346, height=18 * 2.8346),
        Paragraph("GAHONSH COACHING CENTER · CHILD PLAY SCHOOL", styles["brand"]),
        Paragraph(escape(doc["title"]), styles["title"]),
        Paragraph(escape(doc["subtitle"]), styles["subtitle"]),
        Paragraph(f'Version {escape(str(doc.get("version", "1.0")))}', styles["footer"]),
    ]

    for section in doc["sections"]:
        story.extend(section_flowables(section, styles))

    story.extend([
        Spacer(1, 12),
        Paragraph(
            escape(
                "यह स्रोत handover है; स्कूल और जिला विवरण सार्वजनिक करने से पहले पुष्टि करें।"
                if doc.get("language") == "hi"
                else "Source handover only; verify school and district details before public use."
            ),
            styles["footer"],
        ),
    ])

    pdf = SimpleDocTemplate(
        str(output),
        pagesize=A4,
        rightMargin=16 * 2.8346,
        leftMargin=16 * 2.8346,
        topMargin=16 * 2.8346,
        bottomMargin=20 * 2.8346,
        title=doc["title"],
        author="GAHONSH COACHING CENTER",
        subject="School website and parent information",
        pageCompression=1,
    )
    pdf.build(story, onFirstPage=footer_for(doc), onLaterPages=footer_for(doc))
    return output


def main():
    register_fonts()
    documents = json.loads(SOURCE.read_text(encoding="utf-8"))
    documents.extend(json.loads(DELIVERY_SOURCE.read_text(encoding="utf-8")))
    outputs = [render_document(doc) for doc in documents]
    included_downloads = [
        "PARENT-ADMISSION-FORM.pdf",
        "PARENT-HANDBOOK-HINDI.pdf",
        "PARENT-HANDBOOK-ENGLISH.pdf",
        "DAILY-ACTIVITY-TIMETABLE-HINDI.pdf",
        "DAILY-ACTIVITY-TIMETABLE-ENGLISH.pdf",
        "CHILD-SAFETY-GUIDELINES.pdf",
        "GOVERNMENT-GUIDELINES-RESEARCH.pdf",
    ]
    THEME_DOWNLOADS.mkdir(parents=True, exist_ok=True)
    for file_name in included_downloads:
        source = next((item for item in outputs if item.name == file_name), None)
        if source is None:
            raise FileNotFoundError(f"Required theme download was not generated: {file_name}")
        shutil.copy2(source, THEME_DOWNLOADS / file_name)

    print(f"Rendered {len(outputs)} PDFs.")
    for output in outputs:
        print(f"{output.relative_to(ROOT)}\t{output.stat().st_size}")
    print(f"Copied {len(included_downloads)} public parent resources into the WordPress theme.")


if __name__ == "__main__":
    main()
