from pathlib import Path

from docx import Document
from docx.enum.table import WD_CELL_VERTICAL_ALIGNMENT, WD_TABLE_ALIGNMENT
from docx.enum.text import WD_ALIGN_PARAGRAPH
from docx.oxml import OxmlElement
from docx.oxml.ns import qn
from docx.shared import Inches, Pt, RGBColor


ROOT = Path(__file__).resolve().parents[1]
OUTPUT = (
    ROOT
    / "PROJECT_DELIVERY"
    / "05_ADMISSION_FORMS"
    / "Editable_Admission_Form.docx"
)
LOGO_PATH = (
    ROOT
    / "website"
    / "wordpress-theme"
    / "assets"
    / "brand"
    / "gahonsh-logo-512.png"
)
GREEN = "245C4B"
INK = "233A32"
MUTED = "62726C"
FONT = "Nirmala UI"


def set_cell_shading(cell, fill):
    properties = cell._tc.get_or_add_tcPr()
    shading = OxmlElement("w:shd")
    shading.set(qn("w:fill"), fill)
    properties.append(shading)


def set_run_font(run, size=10, bold=False, color=INK):
    run.font.name = FONT
    run.font.size = Pt(size)
    run.font.bold = bold
    run.font.color.rgb = RGBColor.from_string(color)
    run._element.get_or_add_rPr().rFonts.set(qn("w:eastAsia"), FONT)


def add_heading(document, text, level=1):
    paragraph = document.add_paragraph()
    paragraph.paragraph_format.space_before = Pt(11 if level == 1 else 7)
    paragraph.paragraph_format.space_after = Pt(4)
    run = paragraph.add_run(text)
    set_run_font(run, 15 if level == 1 else 11, bold=True, color=GREEN)
    return paragraph


def add_field_table(document, rows):
    table = document.add_table(rows=0, cols=2)
    table.alignment = WD_TABLE_ALIGNMENT.CENTER
    table.style = "Table Grid"
    table.autofit = False
    table.columns[0].width = Inches(2.65)
    table.columns[1].width = Inches(3.75)

    for label, blank in rows:
        cells = table.add_row().cells
        cells[0].width = Inches(2.65)
        cells[1].width = Inches(3.75)
        cells[0].vertical_alignment = WD_CELL_VERTICAL_ALIGNMENT.CENTER
        cells[1].vertical_alignment = WD_CELL_VERTICAL_ALIGNMENT.CENTER
        set_cell_shading(cells[0], "E9F4ED")
        for index, (cell, text) in enumerate(zip(cells, (label, blank))):
            paragraph = cell.paragraphs[0]
            paragraph.paragraph_format.space_after = Pt(2)
            run = paragraph.add_run(text)
            set_run_font(run, 9.5, color=GREEN if index == 0 else MUTED)
    document.add_paragraph().paragraph_format.space_after = Pt(1)


def add_note(document, text):
    paragraph = document.add_paragraph()
    paragraph.paragraph_format.space_after = Pt(5)
    run = paragraph.add_run(text)
    set_run_font(run, 9, color=INK)


def main():
    OUTPUT.parent.mkdir(parents=True, exist_ok=True)
    document = Document()
    section = document.sections[0]
    section.top_margin = Inches(0.55)
    section.bottom_margin = Inches(0.55)
    section.left_margin = Inches(0.58)
    section.right_margin = Inches(0.58)

    normal = document.styles["Normal"]
    normal.font.name = FONT
    normal.font.size = Pt(10)
    normal._element.rPr.rFonts.set(qn("w:eastAsia"), FONT)

    logo = document.add_paragraph()
    logo.alignment = WD_ALIGN_PARAGRAPH.CENTER
    logo.paragraph_format.space_after = Pt(4)
    logo.add_run().add_picture(str(LOGO_PATH), width=Inches(0.72))

    title = document.add_paragraph()
    title.alignment = WD_ALIGN_PARAGRAPH.CENTER
    title.paragraph_format.space_after = Pt(3)
    set_run_font(
        title.add_run("GAHONSH COACHING CENTER"),
        18,
        bold=True,
        color=GREEN,
    )
    subtitle = document.add_paragraph()
    subtitle.alignment = WD_ALIGN_PARAGRAPH.CENTER
    subtitle.paragraph_format.space_after = Pt(8)
    set_run_font(
        subtitle.add_run("Child Play School · अभिभावक / संरक्षक प्रवेश फॉर्म"),
        12,
        bold=True,
        color=INK,
    )
    add_note(
        document,
        "Blank editable paper form / खाली संपादन योग्य कागज़ी फॉर्म. "
        "Complete only the information the school needs and return it directly "
        "to the school. / केवल जरूरी जानकारी भरें और फॉर्म सीधे स्कूल को दें।",
    )

    add_heading(document, "Child information / बच्चे की जानकारी")
    add_field_table(
        document,
        [
            ("Child's full name / बच्चे का पूरा नाम", "______________________________________"),
            ("Date of birth / जन्म तिथि", "______________________________________"),
            ("Gender (optional) / लिंग (वैकल्पिक)", "______________________________________"),
            ("Preferred program / पसंदीदा कार्यक्रम", "______________________________________"),
            ("Previous school / पिछला स्कूल", "______________________________________"),
            ("Preferred admission date / पसंदीदा प्रवेश तिथि", "______________________________________"),
            ("Additional information / अतिरिक्त जानकारी", "______________________________________"),
        ],
    )

    add_heading(document, "Parent / guardian / माता-पिता / अभिभावक")
    add_field_table(
        document,
        [
            ("Father's name (optional) / पिता का नाम (वैकल्पिक)", "______________________________________"),
            ("Mother's name (optional) / माता का नाम (वैकल्पिक)", "______________________________________"),
            ("Primary guardian and relationship / मुख्य अभिभावक और संबंध", "______________________________________"),
            ("Primary phone / मुख्य फोन", "______________________________________"),
            ("Alternate contact (optional) / वैकल्पिक संपर्क", "______________________________________"),
            ("Email (optional) / ईमेल (वैकल्पिक)", "______________________________________"),
            ("Home address / घर का पता", "______________________________________\n______________________________________"),
        ],
    )

    add_heading(document, "Care and emergency details / देखभाल और आपातकालीन जानकारी")
    add_field_table(
        document,
        [
            ("Emergency contact name and phone / आपात संपर्क", "______________________________________"),
            ("Allergy or care information (optional) / एलर्जी या देखभाल (वैकल्पिक)", "______________________________________\n______________________________________"),
            ("Authorized collection person(s), if requested / अधिकृत व्यक्ति (यदि पूछा जाए)", "______________________________________"),
        ],
    )

    add_heading(document, "Declaration and privacy / घोषणा और निजता")
    add_note(
        document,
        "I confirm that the information I choose to provide is accurate to the "
        "best of my knowledge. / मेरी जानकारी के अनुसार मेरे द्वारा दी गई "
        "जानकारी सही है।",
    )
    add_note(
        document,
        "This blank paper form is not submitted to the website. A separate "
        "online form exists but is disabled by default; if enabled, it emails "
        "details to the WordPress administrator and providers may retain copies. "
        "Ask the school how records are stored, who can access them and how long "
        "they are kept. Do not attach identity documents unless the school "
        "explains a lawful need and secure process. Photo consent is separate. / "
        "यह खाली कागज़ी फॉर्म वेबसाइट पर जमा नहीं होता। अलग ऑनलाइन फॉर्म है, "
        "पर वह default से बंद है; चालू होने पर विवरण WordPress प्रशासक को ईमेल "
        "होते हैं और प्रदाता प्रति रख सकते हैं। रिकॉर्ड कहाँ, किसके पास और कितने "
        "समय तक रहते हैं—स्कूल से पूछें। वैध जरूरत और सुरक्षित प्रक्रिया समझे "
        "बिना पहचान दस्तावेज़ न जोड़ें। फोटो की अनुमति अलग है।",
    )
    add_note(
        document,
        "Parent / guardian signature / हस्ताक्षर: "
        "____________________________________    "
        "Date / तारीख: ____________________",
    )
    add_note(
        document,
        "Ask the school to confirm applicable admission age and current "
        "requirements. / लागू प्रवेश आयु और वर्तमान आवश्यकताओं की पुष्टि स्कूल "
        "से करें।",
    )

    footer = section.footer.paragraphs[0]
    footer.alignment = WD_ALIGN_PARAGRAPH.CENTER
    set_run_font(
        footer.add_run(
            "GAHONSH · Blank paper form · Online admission intake is disabled by default"
        ),
        8,
        color=MUTED,
    )
    document.core_properties.title = "Editable Bilingual Admission Form"
    document.core_properties.subject = "Blank parent/guardian paper form"
    document.core_properties.author = "GAHONSH COACHING CENTER"
    document.save(OUTPUT)
    print(f"Created {OUTPUT}")


if __name__ == "__main__":
    main()
