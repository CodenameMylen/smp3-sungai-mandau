import ExcelJS from 'exceljs';

const workbook = new ExcelJS.Workbook();
await workbook.xlsx.readFile('C:/Users/taufi/Desktop/uts.xlsx');

const defectTracking = workbook.getWorksheet('Defect Tracking');
console.log('=== DEFECT TRACKING SHEET ===');
if (defectTracking) {
    for (let i = 1; i <= defectTracking.rowCount; i++) {
        const row = defectTracking.getRow(i);
        const vals = [];
        row.eachCell({ includeEmpty: true }, (cell, colNum) => {
            vals.push(`${colNum}: ${JSON.stringify(cell.value)}`);
        });
        console.log(`Row ${i}: ${vals.join(' | ')}`);
    }
}

const ftrChecklist = workbook.getWorksheet('FTR Checklist');
console.log('\n=== FTR CHECKLIST SHEET ===');
if (ftrChecklist) {
    for (let i = 1; i <= ftrChecklist.rowCount; i++) {
        const row = ftrChecklist.getRow(i);
        const vals = [];
        row.eachCell({ includeEmpty: true }, (cell, colNum) => {
            vals.push(`${colNum}: ${JSON.stringify(cell.value)}`);
        });
        console.log(`Row ${i}: ${vals.join(' | ')}`);
    }
}
