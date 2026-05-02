#!/usr/bin/env python3
"""
Cloudflare R2 Asset Download Script
Downloads files from a Cloudflare R2 bucket to a local directory
while maintaining folder hierarchy.
"""

import os
import sys
from pathlib import Path
import boto3
from botocore.exceptions import ClientError
from typing import List, Optional

# Cloudflare R2 Credentials
R2_ACCOUNT_ID = os.getenv("R2_ACCOUNT_ID")
R2_ACCESS_KEY_ID = os.getenv("R2_ACCESS_KEY_ID")
R2_SECRET_ACCESS_KEY = os.getenv("R2_SECRET_ACCESS_KEY")

# Bucket Configuration
BUCKET_NAME = os.getenv("R2_BUCKET_NAME")
R2_ENDPOINT = os.getenv("R2_ENDPOINT")

# Download Configuration
# Remote prefix in R2 (leave empty to download the whole bucket)
REMOTE_PREFIX = "content/articles/Cartoon" 

# Local directory to save files to
TARGET_DIR = r"c:\Users\Yoga\OneDrive\Desktop\MadrasetElShamamsa-2021\cdn\content\articles\Cartoon"

# ============================================================================
# SCRIPT LOGIC
# ============================================================================

def init_r2_client():
    """Initialize and return an R2 client using boto3."""
    try:
        s3_client = boto3.client(
            's3',
            endpoint_url=R2_ENDPOINT,
            aws_access_key_id=R2_ACCESS_KEY_ID,
            aws_secret_access_key=R2_SECRET_ACCESS_KEY,
            region_name='auto'  # R2 uses 'auto' for region
        )
        print(f"✓ Successfully connected to R2 endpoint: {R2_ENDPOINT}")
        return s3_client
    except Exception as e:
        print(f"✗ Failed to initialize R2 client: {e}")
        sys.exit(1)


def list_r2_files(s3_client, prefix: str = "") -> List[str]:
    """
    List all files in the R2 bucket with a given prefix.
    """
    print(f"\n🔍 Listing files in bucket '{BUCKET_NAME}' with prefix '{prefix}'...")
    
    files = []
    paginator = s3_client.get_paginator('list_objects_v2')
    
    try:
        for page in paginator.paginate(Bucket=BUCKET_NAME, Prefix=prefix):
            if 'Contents' in page:
                for obj in page['Contents']:
                    key = obj['Key']
                    # Skip directores (keys ending with /)
                    if not key.endswith('/'):
                        files.append(key)
        
        print(f"✓ Found {len(files)} file(s).")
        return files
    except Exception as e:
        print(f"✗ Failed to list files: {e}")
        return []


def download_file(s3_client, r2_key: str, local_base_path: str, dry_run: bool = False) -> bool:
    """
    Download a single file from R2.
    """
    try:
        # Create full local path
        # If REMOTE_PREFIX is used, we might want to strip it from the local path 
        # to avoid double nesting, or keep it. Let's keep the full key structure.
        local_file_path = Path(local_base_path) / r2_key
        
        if dry_run:
            print(f"[DRY RUN] Would download: {BUCKET_NAME}/{r2_key}")
            print(f"          → {local_file_path}")
            return True

        # Ensure local directory exists
        local_file_path.parent.mkdir(parents=True, exist_ok=True)
        
        # Download the file
        s3_client.download_file(
            BUCKET_NAME,
            r2_key,
            str(local_file_path)
        )
        
        print(f"✓ Downloaded: {r2_key}")
        return True
        
    except ClientError as e:
        print(f"✗ Failed to download {r2_key}: {e}")
        return False
    except Exception as e:
        print(f"✗ Unexpected error downloading {r2_key}: {e}")
        return False


def main():
    """Main execution function."""
    print("=" * 70)
    print("Cloudflare R2 Asset Download Script")
    print("=" * 70)
    
    # Check if this is a dry run
    dry_run = '--dry-run' in sys.argv
    if dry_run:
        print("\n⚠️  DRY RUN MODE - No files will be downloaded\n")
    
    # Initialize R2 client
    s3_client = init_r2_client()
    
    # Find all files in R2
    r2_keys = list_r2_files(s3_client, REMOTE_PREFIX)
    
    if not r2_keys:
        print("No files found to download.")
        return
    
    # Confirm download
    if not dry_run:
        print(f"\n⚠️  About to download {len(r2_keys)} file(s) from:")
        print(f"   Bucket: {BUCKET_NAME}")
        print(f"   Prefix: {REMOTE_PREFIX or '(root)'}")
        print(f"   Target Directory: {TARGET_DIR}")
        print()
        
        response = input("Continue? (yes/no): ").strip().lower()
        if response not in ['yes', 'y']:
            print("Download cancelled.")
            return
    
    # Download files
    print("\n" + "=" * 70)
    print("Starting download...")
    print("=" * 70 + "\n")
    
    success_count = 0
    failure_count = 0
    
    for r2_key in r2_keys:
        if download_file(s3_client, r2_key, TARGET_DIR, dry_run):
            success_count += 1
        else:
            failure_count += 1
    
    # Summary
    print("\n" + "=" * 70)
    print("Download Summary")
    print("=" * 70)
    
    print(f"\n📊 Results:")
    print(f"   ✓ Successful: {success_count}")
    print(f"   ✗ Failed: {failure_count}")
    print(f"   Total found: {len(r2_keys)}")
    
    if dry_run:
        print("\n💡 This was a dry run. Run without --dry-run to actually download files.")
    
    print("\nTarget directory: " + TARGET_DIR)
    print("=" * 70)


if __name__ == "__main__":
    main()
