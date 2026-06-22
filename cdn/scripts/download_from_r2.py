#!/usr/bin/env python3
"""
Cloudflare R2 Asset Download Script

Downloads files from a Cloudflare R2 bucket to a local directory. By default the
remote prefix is stripped from local paths, so a key like
content/articles/Tari5Kenisa/Foo/All.txt downloads under TARGET/Foo/All.txt.
"""

import argparse
import os
import sys
from pathlib import Path
from typing import List

import boto3
from botocore.exceptions import ClientError

if hasattr(sys.stdout, "reconfigure"):
    sys.stdout.reconfigure(encoding="utf-8")
if hasattr(sys.stderr, "reconfigure"):
    sys.stderr.reconfigure(encoding="utf-8")


# Cloudflare R2 Credentials
R2_ACCOUNT_ID = os.getenv("R2_ACCOUNT_ID")
R2_ACCESS_KEY_ID = os.getenv("R2_ACCESS_KEY_ID")
R2_SECRET_ACCESS_KEY = os.getenv("R2_SECRET_ACCESS_KEY")

# Bucket Configuration
BUCKET_NAME = os.getenv("R2_BUCKET_NAME") or os.getenv("BUCKET_NAME")
R2_ENDPOINT = os.getenv("R2_ENDPOINT")

# Download Configuration
DEFAULT_REMOTE_PREFIX = os.getenv("R2_REMOTE_PREFIX", "content/articles/Cartoon")
DEFAULT_TARGET_DIR = os.getenv(
    "R2_TARGET_DIR",
    r"c:\Users\content\articles\Cartoon",
)


def parse_args() -> argparse.Namespace:
    parser = argparse.ArgumentParser(
        description="Download a prefix from Cloudflare R2."
    )
    parser.add_argument(
        "--prefix",
        default=DEFAULT_REMOTE_PREFIX,
        help="Remote R2 key prefix to list and download.",
    )
    parser.add_argument(
        "--target",
        default=DEFAULT_TARGET_DIR,
        help="Local directory where downloaded files should be written.",
    )
    parser.add_argument(
        "--dry-run",
        action="store_true",
        help="List planned downloads without writing local files.",
    )
    parser.add_argument(
        "--keep-full-key",
        action="store_true",
        help="Keep the full R2 key below the target instead of stripping --prefix.",
    )
    parser.add_argument(
        "--yes",
        action="store_true",
        help="Skip the interactive confirmation for an approved non-dry-run download.",
    )
    return parser.parse_args()


def init_r2_client():
    """Initialize and return an R2 client using boto3."""
    missing = [
        name
        for name, value in {
            "R2_ACCESS_KEY_ID": R2_ACCESS_KEY_ID,
            "R2_SECRET_ACCESS_KEY": R2_SECRET_ACCESS_KEY,
            "R2_BUCKET_NAME": BUCKET_NAME,
            "R2_ENDPOINT": R2_ENDPOINT,
        }.items()
        if not value
    ]
    if missing:
        print(f"Missing required R2 environment variable(s): {', '.join(missing)}")
        sys.exit(1)

    try:
        s3_client = boto3.client(
            "s3",
            endpoint_url=R2_ENDPOINT,
            aws_access_key_id=R2_ACCESS_KEY_ID,
            aws_secret_access_key=R2_SECRET_ACCESS_KEY,
            region_name="auto",
        )
        print(f"Connected to R2 endpoint: {R2_ENDPOINT}")
        return s3_client
    except Exception as e:
        print(f"Failed to initialize R2 client: {e}")
        sys.exit(1)


def list_r2_files(s3_client, prefix: str = "") -> List[str]:
    """List all files in the R2 bucket with a given prefix."""
    print(f"\nListing files in bucket '{BUCKET_NAME}' with prefix '{prefix}'...")

    files = []
    paginator = s3_client.get_paginator("list_objects_v2")

    try:
        for page in paginator.paginate(Bucket=BUCKET_NAME, Prefix=prefix):
            if "Contents" in page:
                for obj in page["Contents"]:
                    key = obj["Key"]
                    if not key.endswith("/"):
                        files.append(key)

        print(f"Found {len(files)} file(s).")
        return files
    except Exception as e:
        print(f"Failed to list files: {e}")
        return []


def local_path_for_key(
    r2_key: str,
    local_base_path: str,
    remote_prefix: str = "",
    keep_full_key: bool = False,
) -> Path:
    """Return the local destination for an R2 key."""
    relative_key = r2_key
    normalized_prefix = remote_prefix.strip("/")
    if not keep_full_key and normalized_prefix:
        if r2_key == normalized_prefix:
            relative_key = Path(r2_key).name
        elif r2_key.startswith(normalized_prefix + "/"):
            relative_key = r2_key[len(normalized_prefix) + 1 :]

    if not relative_key or relative_key.startswith("../") or "/../" in relative_key:
        raise ValueError(f"Unsafe R2 key for local download: {r2_key}")

    return Path(local_base_path) / Path(relative_key)


def download_file(
    s3_client,
    r2_key: str,
    local_base_path: str,
    remote_prefix: str = "",
    dry_run: bool = False,
    keep_full_key: bool = False,
) -> bool:
    """Download a single file from R2."""
    try:
        local_file_path = local_path_for_key(
            r2_key, local_base_path, remote_prefix, keep_full_key
        )

        if dry_run:
            print(f"[DRY RUN] Would download: {BUCKET_NAME}/{r2_key}")
            print(f"          -> {local_file_path}")
            return True

        local_file_path.parent.mkdir(parents=True, exist_ok=True)
        s3_client.download_file(BUCKET_NAME, r2_key, str(local_file_path))

        print(f"Downloaded: {r2_key}")
        return True
    except ClientError as e:
        print(f"Failed to download {r2_key}: {e}")
        return False
    except Exception as e:
        print(f"Unexpected error downloading {r2_key}: {e}")
        return False


def main():
    """Main execution function."""
    args = parse_args()
    target_dir = str(Path(args.target))

    print("=" * 70)
    print("Cloudflare R2 Asset Download Script")
    print("=" * 70)
    print(f"Prefix: {args.prefix or '(root)'}")
    print(f"Target: {target_dir}")
    print(f"Path mode: {'keep full key' if args.keep_full_key else 'strip prefix'}")

    if args.dry_run:
        print("\nDRY RUN MODE - No files will be downloaded\n")

    s3_client = init_r2_client()
    r2_keys = list_r2_files(s3_client, args.prefix)

    if not r2_keys:
        print("No files found to download.")
        return

    if not args.dry_run:
        print(f"\nAbout to download {len(r2_keys)} file(s) from:")
        print(f"   Bucket: {BUCKET_NAME}")
        print(f"   Prefix: {args.prefix or '(root)'}")
        print(f"   Target Directory: {target_dir}")
        print()

        if not args.yes:
            response = input("Continue? (yes/no): ").strip().lower()
            if response not in ["yes", "y"]:
                print("Download cancelled.")
                return

    print("\n" + "=" * 70)
    print("Starting download...")
    print("=" * 70 + "\n")

    success_count = 0
    failure_count = 0

    for r2_key in r2_keys:
        if download_file(
            s3_client,
            r2_key,
            target_dir,
            args.prefix,
            args.dry_run,
            args.keep_full_key,
        ):
            success_count += 1
        else:
            failure_count += 1

    print("\n" + "=" * 70)
    print("Download Summary")
    print("=" * 70)
    print("\nResults:")
    print(f"   Successful: {success_count}")
    print(f"   Failed: {failure_count}")
    print(f"   Total found: {len(r2_keys)}")

    if args.dry_run:
        print("\nThis was a dry run. Run without --dry-run to actually download files.")

    print("\nTarget directory: " + target_dir)
    print("=" * 70)


if __name__ == "__main__":
    main()
