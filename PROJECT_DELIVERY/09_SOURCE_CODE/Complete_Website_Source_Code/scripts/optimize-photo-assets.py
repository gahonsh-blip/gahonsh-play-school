import argparse
from pathlib import Path

from PIL import Image, ImageOps


PHOTO_SLUGS = (
    "classroom-colouring",
    "guided-painting",
    "outdoor-circle-time",
    "creative-painting",
    "teacher-guided-art",
    "classroom-play",
    "story-time",
    "building-blocks",
    "group-art-activity",
    "outdoor-learning",
    "colourful-blocks",
    "classroom-art",
)
TARGET_WIDTHS = (480, 960, 1440)


def main():
    parser = argparse.ArgumentParser(description="Create metadata-free responsive WebP photos.")
    parser.add_argument("source_dir", type=Path, help="Folder containing the 12 supplied JFIF photos.")
    parser.add_argument(
        "--output-dir",
        type=Path,
        default=Path(__file__).resolve().parents[1]
        / "website"
        / "wordpress-theme"
        / "assets"
        / "images",
    )
    args = parser.parse_args()

    sources = sorted(args.source_dir.glob("*.jfif"))
    if len(sources) != len(PHOTO_SLUGS):
        raise ValueError(
            f"Expected exactly {len(PHOTO_SLUGS)} JFIF photos, found {len(sources)}."
        )

    args.output_dir.mkdir(parents=True, exist_ok=True)
    total_bytes = 0
    for source, slug in zip(sources, PHOTO_SLUGS):
        with Image.open(source) as opened:
            image = ImageOps.exif_transpose(opened).convert("RGB")
            source_width, source_height = image.size
            widths = sorted({min(width, source_width) for width in TARGET_WIDTHS})
            for width in widths:
                height = round(source_height * width / source_width)
                resized = image.resize((width, height), Image.Resampling.LANCZOS)
                output = args.output_dir / f"{slug}-{width}.webp"
                resized.save(output, "WEBP", quality=76, method=6)
                total_bytes += output.stat().st_size
                print(f"{output.name}\t{width}x{height}\t{output.stat().st_size}")
    print(f"Generated {len(sources)} responsive photo sets ({total_bytes} bytes total).")


if __name__ == "__main__":
    main()
