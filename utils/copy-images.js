import fs from 'fs';
import path from 'path';

// Ensure the target directory exists
const targetDir = path.resolve('../public/images');
if (!fs.existsSync(targetDir)) {
  fs.mkdirSync(targetDir, { recursive: true });
}

// Copy files from resources/img to public/images
const sourceDir = path.resolve('../resources/img');
if (fs.existsSync(sourceDir)) {
  copyFilesRecursively(sourceDir, targetDir);
}

function copyFilesRecursively(source, destination) {
  const files = fs.readdirSync(source);

  files.forEach((file) => {
    const sourcePath = path.join(source, file);
    const destPath = path.join(destination, file);

    const stats = fs.statSync(sourcePath);

    if (stats.isDirectory()) {
      if (!fs.existsSync(destPath)) {
        fs.mkdirSync(destPath, { recursive: true });
      }
      copyFilesRecursively(sourcePath, destPath);
    } else {
      fs.copyFileSync(sourcePath, destPath);
      console.log(`Copied: ${sourcePath} to ${destPath}`);
    }
  });
}

console.log('Image copy complete!');
