import { jsPDF } from 'jspdf';
import autoTable from 'jspdf-autotable';

const doctor = 'Dr. Eyecarehealth';
const patient = 'Pedro Lima';
const cpf = '50111843820';
const latMap = { AO: 'A.O', OD: 'O.D', OE: 'O.E' };

export function generateExamPdf(packages, avulsos) {
    const total = packages.length + (avulsos.length > 0 ? 1 : 0);
    total <= 1 ? onePage(packages, avulsos) : multiPage(packages, avulsos);
}

function buildBlocks(packages, avulsos) {
    const blocks = packages.map(pkg => ({
        name: pkg.name,
        observations: pkg.observations || '',
        exams: pkg.exams
    }));

    if (avulsos.length > 0) {
        blocks.push({ name: 'Exames Avulsos', observations: '', exams: avulsos });
    }

    return blocks;
}

function onePage(packages, avulsos) {
    const doc = new jsPDF({ unit: 'mm', format: 'a4' });
    let y = header(doc, 20);

    buildBlocks(packages, avulsos).forEach((block, idx) => {
        if (idx > 0) {
            doc.setDrawColor(200, 200, 200);
            doc.line(14, y + 4, 196, y + 4);
            y += 10;
        }

        doc.setFont('helvetica', 'bold');
        doc.setFontSize(10);
        doc.text(block.name, 14, y);
        y += 6;

        y = table(doc, block.exams, y) + 4;

        if (block.observations) {
            doc.setFont('helvetica', 'normal');
            doc.setFontSize(8);
            const lines = doc.splitTextToSize(`Observação: ${block.observations}`, 180);
            doc.text(lines, 14, y);
            y += lines.length * 4 + 2;
        }
    });

    footer(doc);
    doc.save('solicitacao-exames.pdf');
}

function multiPage(packages, avulsos) {
    const doc = new jsPDF({ unit: 'mm', format: 'a4' });

    buildBlocks(packages, avulsos).forEach((block, idx) => {
        if (idx > 0) doc.addPage();

        let y = header(doc, 20);

        doc.setFont('helvetica', 'bold');
        doc.setFontSize(10);
        doc.text(block.name, 14, y);
        y += 6;

        y = table(doc, block.exams, y) + 4;

        if (block.observations) {
            doc.setFont('helvetica', 'normal');
            doc.setFontSize(8);
            const lines = doc.splitTextToSize(`Observação: ${block.observations}`, 180);
            doc.text(lines, 14, y);
        }

        footer(doc);
    });

    doc.save('solicitacao-exames.pdf');
}

function header(doc, y) {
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

function footer(doc) {
    const h = doc.internal.pageSize.height;
    const date = new Date().toLocaleDateString('pt-BR', { day: 'numeric', month: 'long', year: 'numeric' });

    doc.setFont('helvetica', 'normal');
    doc.setFontSize(9);
    doc.text(`São Paulo, ${date}`, 105, h - 30, { align: 'center' });
    doc.line(65, h - 20, 145, h - 20);
    doc.text(doctor, 105, h - 14, { align: 'center' });
}

function table(doc, exams, startY) {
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
