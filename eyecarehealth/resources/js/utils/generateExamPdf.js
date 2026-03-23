import { jsPDF } from 'jspdf';
import autoTable from 'jspdf-autotable';

const doctor = 'Dr. Maria Silva';
const patient = 'João da Silva';
const cpf = '50111843820';

export function generateExamPdf(packages, avulsos) {
    const allGroups = new Set();

    packages.forEach(pkg => pkg.exams.forEach(e => allGroups.add(e.group || 'Individual')));
    avulsos.forEach(e => allGroups.add(e.group || 'Individual'));

    if (allGroups.size <= 1) {
        generateSinglePdf(packages, avulsos);
    } else {
        generateMultiPdf(packages, avulsos, allGroups);
    }
}

function generateSinglePdf(packages, avulsos) {
    const doc = new jsPDF({ unit: 'mm', format: 'a4' });
    let y = renderHeader(doc, 20);

    const byGroup = {};

    packages.forEach(pkg => {
        pkg.exams.forEach(exam => {
            const g = exam.group || 'Individual';
            if (!byGroup[g]) byGroup[g] = [];
            byGroup[g].push({ ...exam, fromPkg: pkg.name, fromPkgObs: pkg.observations });
        });
    });

    avulsos.forEach(exam => {
        const g = exam.group || 'Individual';
        if (!byGroup[g]) byGroup[g] = [];
        byGroup[g].push({ ...exam, fromPkg: null, fromPkgObs: null });
    });

    const entries = Object.entries(byGroup);
    entries.forEach(([, exams], idx) => {
        if (idx > 0) {
            doc.setDrawColor(200, 200, 200);
            doc.line(14, y + 4, 196, y + 4);
            y += 10;
        }

        const pkgNames = [...new Set(exams.filter(e => e.fromPkg).map(e => e.fromPkg))];
        if (pkgNames.length > 0) {
            doc.setFont('helvetica', 'bold');
            doc.setFontSize(10);
            doc.text(pkgNames.join(' / '), 14, y);
            y += 6;
        }

        y = renderTable(doc, exams, y) + 4;

        const observations = [...new Set(exams.filter(e => e.fromPkgObs).map(e => e.fromPkgObs))];
        observations.forEach(obs => {
            doc.setFont('helvetica', 'normal');
            doc.setFontSize(8);
            const lines = doc.splitTextToSize(`Observação: ${obs}`, 180);
            doc.text(lines, 14, y);
            y += lines.length * 4 + 2;
        });
    });

    renderFooter(doc);
    doc.save('solicitacao-exames.pdf');
}

function generateMultiPdf(packages, avulsos, allGroups) {
    const doc = new jsPDF({ unit: 'mm', format: 'a4' });

    const blocks = packages.map(pkg => {
        const byGroup = {};
        pkg.exams.forEach(exam => {
            const g = exam.group || 'Individual';
            if (!byGroup[g]) byGroup[g] = [];
            byGroup[g].push(exam);
        });
        return { name: pkg.name, observations: pkg.observations || '', byGroup };
    });

    if (avulsos.length > 0) {
        const byGroup = {};
        avulsos.forEach(exam => {
            const g = exam.group || 'Individual';
            if (!byGroup[g]) byGroup[g] = [];
            byGroup[g].push(exam);
        });
        blocks.push({ name: 'Exames Avulsos', observations: '', byGroup });
    }

    let firstPage = true;
    allGroups.forEach(group => {
        const blocksInGroup = blocks.filter(b => b.byGroup[group]);
        if (!blocksInGroup.length) return;

        if (!firstPage) doc.addPage();
        firstPage = false;

        let y = renderHeader(doc, 20);

        blocksInGroup.forEach((block, idx) => {
            if (idx > 0) {
                doc.setDrawColor(200, 200, 200);
                doc.line(14, y + 4, 196, y + 4);
                y += 10;
            }

            doc.setFont('helvetica', 'bold');
            doc.setFontSize(10);
            doc.text(block.name, 14, y);
            y += 6;

            y = renderTable(doc, block.byGroup[group], y) + 4;

            if (block.observations) {
                doc.setFont('helvetica', 'normal');
                doc.setFontSize(8);
                const lines = doc.splitTextToSize(`Observação: ${block.observations}`, 180);
                doc.text(lines, 14, y);
                y += lines.length * 4 + 2;
            }
        });

        renderFooter(doc);
    });

    doc.save('solicitacao-exames.pdf');
}

function renderHeader(doc, y) {
    doc.setFont('helvetica', 'bold');
    doc.setFontSize(14);
    doc.text('Solicitação de Exames', 105, y, { align: 'center' });

    doc.setFont('helvetica', 'normal');
    doc.setFontSize(10);
    doc.text(`Realizado por: ${doctor}`, 14, y + 10);
    doc.text(`Paciente: ${patient}`, 14, y + 16);
    doc.text(`CPF: ${cpf}`, 14, y + 22);

    return y + 30;
}

function renderFooter(doc) {
    const pageH = doc.internal.pageSize.height;
    const date = new Date().toLocaleDateString('pt-BR', { day: 'numeric', month: 'long', year: 'numeric' });

    doc.setFont('helvetica', 'normal');
    doc.setFontSize(9);
    doc.text(`São Paulo, ${date}`, 105, pageH - 30, { align: 'center' });
    doc.line(65, pageH - 20, 145, pageH - 20);
    doc.text(doctor, 105, pageH - 14, { align: 'center' });
}

function renderTable(doc, exams, startY) {
    const latMap = { AO: 'A.O', OD: 'O.D', OE: 'O.E' };

    autoTable(doc, {
        startY,
        head: [['Exame', 'Lat.']],
        body: exams.map(e => [
            e.name + (e.comment ? `\nObs.: ${e.comment}` : ''),
            latMap[e.laterality] || ''
        ]),
        theme: 'grid',
        styles: { fontSize: 9, cellPadding: 3 },
        headStyles: { fillColor: [255, 255, 255], textColor: [0, 0, 0], fontStyle: 'bold' },
        columnStyles: { 1: { cellWidth: 20, halign: 'center' } },
        margin: { left: 14, right: 14 }
    });

    return doc.lastAutoTable.finalY;
}
