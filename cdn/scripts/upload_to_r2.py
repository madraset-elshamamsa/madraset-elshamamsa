#!/usr/bin/env python3
"""
Cloudflare R2 Asset Upload Script
Uploads images, text files, and PDFs from a local directory to Cloudflare R2 bucket 
while maintaining folder hierarchy.
"""

import os
import sys
from pathlib import Path
import mimetypes
import boto3
from botocore.exceptions import ClientError
from typing import List, Tuple, Dict

# Cloudflare R2 Credentials
R2_ACCOUNT_ID = os.getenv("R2_ACCOUNT_ID")
R2_ACCESS_KEY_ID = os.getenv("R2_ACCESS_KEY_ID")
R2_SECRET_ACCESS_KEY = os.getenv("R2_SECRET_ACCESS_KEY")

# Bucket Configuration
BUCKET_NAME = os.getenv("R2_BUCKET_NAME")
R2_ENDPOINT = os.getenv("R2_ENDPOINT")

# Upload Configuration
SOURCE_DIR = r"c:\Users\Yoga\OneDrive\Desktop\MadrasetElShamamsa-2021\madraset-elshamamsa.com\articles\Ma3lomat\ma3lomaGeneration"

# File type configurations with their respective R2 destination paths
FILE_TYPE_CONFIG = {
    #'images': {
    #    'extensions': {'.jpg', '.jpeg', '.png', '.gif', '.bmp', '.webp', '.svg', '.ico', '.tiff', '.tif'},
    #    'destination_prefix': 'images/articles/Ketab/SefrSummary',
    #    'description': 'Images'
    #},
    'txt': {
        'extensions': {'.txt'},
        'destination_prefix': 'content/articles/Ma3lomat',
        'description': 'text files'
    },
    'html': {
        'extensions': {'.html'},
        'destination_prefix': 'content/articles/Ma3lomat',
        'description': 'html files'
    }
}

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


def get_mime_type(file_path: str) -> str:
    """Get MIME type for a file."""
    mime_type, _ = mimetypes.guess_type(file_path)
    return mime_type or 'application/octet-stream'


def get_file_type(file_ext: str) -> str:
    """
    Determine the file type category based on extension.
    Returns: 'images', 'text', 'pdf', or None if not supported
    """
    file_ext = file_ext.lower()
    for file_type, config in FILE_TYPE_CONFIG.items():
        if file_ext in config['extensions']:
            return file_type
    return None


def find_files(source_dir: str) -> Dict[str, List[Tuple[str, str]]]:
    """
    Recursively find all supported files in the source directory.
    Returns dict of file type -> list of tuples: (absolute_path, relative_path)
    """
    files_by_type = {file_type: [] for file_type in FILE_TYPE_CONFIG.keys()}
    source_path = Path(source_dir)
    
    if not source_path.exists():
        print(f"✗ Source directory does not exist: {source_dir}")
        sys.exit(1)
    
    print(f"\n📁 Scanning directory: {source_dir}")
    
    for root, dirs, files in os.walk(source_dir):
        for file in files:
            file_path = Path(root) / file
            file_ext = file_path.suffix.lower()
            
            # Skip .php files
            if file_ext == '.php':
                continue
            
            file_type = get_file_type(file_ext)
            if file_type:
                absolute_path = str(file_path)
                relative_path = str(file_path.relative_to(source_path))
                files_by_type[file_type].append((absolute_path, relative_path))
    
    # Print summary
    total_files = sum(len(files) for files in files_by_type.values())
    print(f"\n✓ Found {total_files} file(s) to upload:")
    for file_type, files in files_by_type.items():
        if files:
            config = FILE_TYPE_CONFIG[file_type]
            print(f"  • {config['description']}: {len(files)}")
    print()
    
    return files_by_type



def upload_file(s3_client, local_path: str, r2_key: str, dry_run: bool = False) -> bool:
    """
    Upload a single file to R2.
    
    Args:
        s3_client: Boto3 S3 client
        local_path: Local file path
        r2_key: Destination key in R2 bucket
        dry_run: If True, only simulate the upload
    
    Returns:
        True if successful, False otherwise
    """
    try:
        file_size = os.path.getsize(local_path)
        mime_type = get_mime_type(local_path)
        
        if dry_run:
            print(f"[DRY RUN] Would upload: {local_path}")
            print(f"          → {BUCKET_NAME}/{r2_key}")
            print(f"          Size: {file_size:,} bytes, Type: {mime_type}\n")
            return True
        
        # Upload the file
        s3_client.upload_file(
            local_path,
            BUCKET_NAME,
            r2_key,
            ExtraArgs={
                'ContentType': mime_type,
                'CacheControl': 'public, max-age=31536000',  # Cache for 1 year
            }
        )
        
        print(f"✓ Uploaded: {r2_key}")
        print(f"  Size: {file_size:,} bytes, Type: {mime_type}")
        return True
        
    except ClientError as e:
        print(f"✗ Failed to upload {local_path}: {e}")
        return False
    except Exception as e:
        print(f"✗ Unexpected error uploading {local_path}: {e}")
        return False


def main():
    """Main execution function."""
    print("=" * 70)
    print("Cloudflare R2 Asset Upload Script")
    print("=" * 70)
    
    # Check if this is a dry run
    dry_run = '--dry-run' in sys.argv
    if dry_run:
        print("\n⚠️  DRY RUN MODE - No files will be uploaded\n")
    
    # Initialize R2 client
    s3_client = init_r2_client()
    
    # Find all files
    files_by_type = find_files(SOURCE_DIR)
    
    # Calculate total files
    total_files = sum(len(files) for files in files_by_type.values())
    
    if total_files == 0:
        print("No files found to upload.")
        return
    
    # Confirm upload
    if not dry_run:
        print(f"\n⚠️  About to upload {total_files} file(s) to:")
        print(f"   Bucket: {BUCKET_NAME}")
        print(f"   Endpoint: {R2_ENDPOINT}")
        print(f"\n   File type destinations:")
        for file_type, files in files_by_type.items():
            if files:
                config = FILE_TYPE_CONFIG[file_type]
                print(f"   • {config['description']}: {config['destination_prefix']}/")
        print()
        
        response = input("Continue? (yes/no): ").strip().lower()
        if response not in ['yes', 'y']:
            print("Upload cancelled.")
            return
    
    # Upload files
    print("\n" + "=" * 70)
    print("Starting upload...")
    print("=" * 70 + "\n")
    
    success_count = 0
    failure_count = 0
    stats_by_type = {file_type: {'success': 0, 'failure': 0} for file_type in FILE_TYPE_CONFIG.keys()}
    
    for file_type, files in files_by_type.items():
        if not files:
            continue
            
        config = FILE_TYPE_CONFIG[file_type]
        destination_prefix = config['destination_prefix']
        
        print(f"\n📤 Uploading {config['description']} ({len(files)} files)...")
        print("-" * 70)
        
        for local_path, relative_path in files:
            # Construct R2 key with proper path separators
            r2_key = f"{destination_prefix}/{relative_path}".replace('\\', '/')
            
            if upload_file(s3_client, local_path, r2_key, dry_run):
                success_count += 1
                stats_by_type[file_type]['success'] += 1
            else:
                failure_count += 1
                stats_by_type[file_type]['failure'] += 1
    
    # Summary
    print("\n" + "=" * 70)
    print("Upload Summary")
    print("=" * 70)
    
    # Overall stats
    print(f"\n📊 Overall:")
    print(f"   ✓ Successful: {success_count}")
    print(f"   ✗ Failed: {failure_count}")
    print(f"   Total: {total_files}")
    
    # Per-type stats
    print(f"\n📋 By File Type:")
    for file_type, stats in stats_by_type.items():
        if stats['success'] > 0 or stats['failure'] > 0:
            config = FILE_TYPE_CONFIG[file_type]
            print(f"   {config['description']}:")
            print(f"      ✓ Success: {stats['success']}")
            if stats['failure'] > 0:
                print(f"      ✗ Failed: {stats['failure']}")
    
    if dry_run:
        print("\n💡 This was a dry run. Run without --dry-run to actually upload files.")
    
    print("=" * 70)


if __name__ == "__main__":
    main()

