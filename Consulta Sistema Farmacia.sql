--01. Generar la columna producto en la tabla catalogo
select * from catalogos
ALTER TABLE catalogos
ADD producto AS (medicament + ' ' + concentrac+' '+presentaci+' '+ff) PERSISTED;