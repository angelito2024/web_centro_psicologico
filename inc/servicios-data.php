<?php
// Datos de cada servicio (extraídos del inicio). Edita aquí el texto de las páginas /servicios/<slug>.

const SERVICIO_CATEGORIAS = array (
  'ninos' => 'Niños y adolescentes',
  'adultos' => 'Adultos, parejas y familias',
  'talleres' => 'Talleres',
);

const SERVICIOS = array (
  'consulta-psicologica-infantil' => 
  array (
    'titulo' => 'Consulta psicológica infantil',
    'categoria' => 'ninos',
    'imagen' => 'images/captura.webp',
    'contenido' => '<p>La consulta psicológica dura <strong>de 30 a 45 minutos aproximadamente</strong> y tiene tres objetivos principales:</p>
<ul>
                    <li>Identificar el motivo que te preocupa sobre tu hijo o hija.</li>
                    <li>Brindarte asesoría y consejería para que tengas información amplia sobre el motivo de consulta.</li>
                    <li>Determinar si es necesario derivar el caso a una evaluación psicológica.</li>
                    <li>Tú eliges ser atendido por un psicólogo o una psicóloga, según tu bienestar y comodidad.</li>
                  </ul>',
  ),
  'evaluacion-psicologica-infantil' => 
  array (
    'titulo' => 'Evaluación psicológica infantil',
    'categoria' => 'ninos',
    'imagen' => 'images/evaluacion-psicologica-infantil.webp',
    'contenido' => '<p>La evaluación psicológica infantil tiene como objetivo principal la presunción diagnóstica: nos permite conocer el estado del menor y determinar si es necesario derivarlo a una terapia según el resultado de su informe psicológico.</p>
<ul>
                    <li>Consta de <strong>4 sesiones</strong> de <strong>45 minutos aproximadamente</strong> cada una.</li>
                    <li>La 1.ª sesión es solo con los padres, para obtener mayor información sobre el desarrollo del menor; la 2.ª, 3.ª y 4.ª sesión son solo con el menor.</li>
                    <li>Las citas pueden ser diarias o interdiarias, según la disponibilidad del evaluado. <strong>48 horas</strong> después se entrega el informe psicológico emitido por el psicólogo o la psicóloga que realizó la evaluación.</li>
                  </ul>',
  ),
  'terapia-emocional' => 
  array (
    'titulo' => 'Terapia emocional',
    'categoria' => 'ninos',
    'imagen' => 'images/terapia-emocional.webp',
    'contenido' => '<p>El tratamiento psicológico es un proceso de mejora en el que se usan diferentes técnicas según el estado del paciente.</p>
<ul>
                    <li>Incluye <strong>8 sesiones al mes</strong> (<strong>2 veces por semana</strong>) de <strong>45 minutos</strong> cada una.</li>
                    <li>Al terminar, el psicólogo o la psicóloga te entrega un <strong>informe de evolución</strong> del paciente durante la terapia.</li>
                    <li>Se atienden casos de ansiedad y depresión infantil, baja autoestima, inseguridad, temores irracionales, enuresis, encopresis, entre otros.</li>
                    <li>También ofrecemos un programa de <strong>12 sesiones al mes</strong>.</li>
                  </ul>',
  ),
  'terapia-de-modificacion-de-conducta' => 
  array (
    'titulo' => 'Terapia de modificación de conducta',
    'categoria' => 'ninos',
    'imagen' => 'images/terapia-modificacion-conducta.webp',
    'contenido' => '<p>El tratamiento psicológico es un proceso de mejora en el que se usan diferentes técnicas según el estado del paciente.</p>
<ul>
                    <li>Incluye <strong>8 sesiones al mes</strong> (<strong>2 veces por semana</strong>) de <strong>45 minutos</strong> cada una.</li>
                    <li>Al terminar, el psicólogo o la psicóloga te entrega un <strong>informe de evolución</strong> del paciente durante la terapia.</li>
                    <li>Se atienden casos de impulsividad, dificultad para seguir instrucciones, baja tolerancia a la frustración, agresividad, entre otros.</li>
                    <li>También ofrecemos un programa de <strong>12 sesiones al mes</strong>.</li>
                  </ul>',
  ),
  'terapia-de-atencion-y-concentracion' => 
  array (
    'titulo' => 'Terapia de atención y concentración',
    'categoria' => 'ninos',
    'imagen' => 'images/terapia-atencion-concentracion.webp',
    'contenido' => '<p>El tratamiento psicológico es un proceso de mejora en el que se usan diferentes técnicas según el estado del paciente.</p>
<ul>
                    <li>Incluye <strong>8 sesiones al mes</strong> (<strong>2 veces por semana</strong>) de <strong>45 minutos</strong> cada una.</li>
                    <li>Al terminar, el psicólogo o la psicóloga te entrega un <strong>informe de evolución</strong> del paciente durante la terapia.</li>
                    <li>Se atienden casos de déficit de atención sostenida, dividida y selectiva, así como dificultades para retener información en la memoria de corto y largo plazo, entre otros.</li>
                    <li>También ofrecemos un programa de <strong>12 sesiones al mes</strong>.</li>
                  </ul>',
  ),
  'terapia-de-aprendizaje' => 
  array (
    'titulo' => 'Terapia de aprendizaje',
    'categoria' => 'ninos',
    'imagen' => 'images/terapia-aprendizaje.webp',
    'contenido' => '<p>El tratamiento psicológico es un proceso de mejora en el que se usan diferentes técnicas según el estado del paciente.</p>
<ul>
                    <li>Incluye <strong>8 sesiones al mes</strong> (<strong>2 veces por semana</strong>) de <strong>45 minutos</strong> cada una.</li>
                    <li>Al terminar, el psicólogo o la psicóloga te entrega un <strong>informe de evolución</strong> del paciente durante la terapia.</li>
                    <li>Se atienden casos de aprendizaje lento, dificultades en la comprensión lectora y posibles trastornos específicos del aprendizaje (lectura, expresión escrita, habilidades matemáticas), entre otros.</li>
                    <li>También ofrecemos un programa de <strong>12 sesiones al mes</strong>.</li>
                  </ul>',
  ),
  'evaluacion-de-orientacion-vocacional' => 
  array (
    'titulo' => 'Evaluación de orientación vocacional',
    'categoria' => 'ninos',
    'imagen' => 'images/evaluacion-orientacion-vocacional.webp',
    'contenido' => '<p>La evaluación de orientación vocacional está a cargo de nuestro equipo de psicólogos y psicólogas y tiene como objetivo principal conocer las opciones profesionales de la persona evaluada.</p>
<ul>
                    <li>Consta de <strong>3 sesiones</strong> de <strong>45 minutos aproximadamente</strong> cada una.</li>
                    <li>Las citas pueden ser diarias o interdiarias, según la disponibilidad del evaluado. <strong>48 horas</strong> después se entrega el informe de orientación vocacional.</li>
                  </ul>',
  ),
  'consulta-psicologica-adulto' => 
  array (
    'titulo' => 'Consulta psicológica adulto',
    'categoria' => 'adultos',
    'imagen' => 'images/consulta-psicologica-adulto.webp',
    'contenido' => '<p>La consulta psicológica dura <strong>de 30 a 45 minutos aproximadamente</strong> y tiene tres objetivos principales:</p>
<ul>
                    <li>Identificar el motivo que te preocupa o aqueja.</li>
                    <li>Brindarte asesoría y consejería para que tengas información amplia sobre el motivo de consulta.</li>
                    <li>Determinar si es necesario derivar el caso a una evaluación psicológica.</li>
                    <li>Puedes elegir ser atendido por un psicólogo o una psicóloga: estamos comprometidos con tu bienestar y comodidad.</li>
                  </ul>',
  ),
  'consulta-psicologica-de-pareja' => 
  array (
    'titulo' => 'Consulta psicológica de pareja',
    'categoria' => 'adultos',
    'imagen' => 'images/consulta-psicologica-pareja.webp',
    'contenido' => '<p>La consulta psicológica de pareja dura <strong>de 40 a 60 minutos aproximadamente</strong> y tiene tres objetivos principales:</p>
<ul>
                    <li>Identificar el motivo que preocupa o aqueja a la pareja.</li>
                    <li>Brindarles asesoría y consejería para que tengan información amplia sobre el motivo de consulta.</li>
                    <li>Determinar si es necesario derivar el caso a una evaluación psicológica.</li>
                  </ul>',
  ),
  'consulta-psicologica-familiar' => 
  array (
    'titulo' => 'Consulta psicológica familiar',
    'categoria' => 'adultos',
    'imagen' => 'images/consulta-psicologica-familiar.webp',
    'contenido' => '<p>La consulta psicológica familiar dura <strong>de 40 a 60 minutos aproximadamente</strong> y tiene tres objetivos principales:</p>
<ul>
                    <li>Identificar el motivo que preocupa o afecta la estabilidad familiar.</li>
                    <li>Brindarles asesoría y consejería para que tengan información amplia sobre el motivo de consulta.</li>
                    <li>Determinar si es necesario derivar el caso a una evaluación psicológica.</li>
                  </ul>',
  ),
  'evaluacion-psicologica-adulto' => 
  array (
    'titulo' => 'Evaluación psicológica adulto',
    'categoria' => 'adultos',
    'imagen' => 'images/evaluacion-psicologica-adulto.webp',
    'contenido' => '<p>La evaluación psicológica para adultos tiene como objetivo principal la presunción diagnóstica: nos permite conocer el estado del evaluado y determinar si es necesario derivarlo a una terapia según el resultado de su informe psicológico.</p>
<ul>
                    <li>Consta de <strong>3 sesiones</strong> de <strong>45 minutos aproximadamente</strong> cada una. En las tres sesiones participa solo la persona evaluada.</li>
                    <li>Las citas pueden ser diarias o interdiarias, según la disponibilidad del evaluado. <strong>48 horas</strong> después se entrega el informe psicológico.</li>
                  </ul>',
  ),
  'terapia-psicologica-para-adulto' => 
  array (
    'titulo' => 'Terapia psicológica para adulto',
    'categoria' => 'adultos',
    'imagen' => 'images/terapia-psicologica-adulto.webp',
    'contenido' => '<p>El tratamiento psicológico es un proceso de mejora en el que se usan diferentes técnicas según el estado del paciente.</p>
<ul>
                    <li>Incluye <strong>8 sesiones al mes</strong> (<strong>2 veces por semana</strong>) de <strong>45 minutos</strong> cada una.</li>
                    <li>Al terminar se entrega un <strong>informe de evolución</strong> del paciente durante su proceso terapéutico.</li>
                    <li>Se atienden casos de duelo, control de la ira, estrés, ansiedad, depresión, fobias, ataques de pánico, adicciones, traumas emocionales, posible trastorno obsesivo-compulsivo (TOC), trastornos alimenticios, trastornos del sueño, problemas de la vida diaria y de autoestima.</li>
                    <li>También ofrecemos un programa de <strong>12 sesiones al mes</strong> (<strong>3 veces por semana</strong>, 45 minutos por sesión).</li>
                  </ul>',
  ),
  'terapia-de-pareja' => 
  array (
    'titulo' => 'Terapia de pareja',
    'categoria' => 'adultos',
    'imagen' => 'images/terapia-pareja-2.webp',
    'contenido' => '<p>La psicoterapia de pareja es un proceso de mejora en el que se usan diferentes técnicas según la situación de la pareja, ya sean enamorados, novios, casados o convivientes.</p>
<ul>
                    <li>Incluye <strong>8 sesiones al mes</strong> (<strong>2 veces por semana</strong>) de <strong>45 minutos</strong> cada una.</li>
                    <li>Al terminar se entrega un <strong>informe de evolución</strong> de la psicoterapia de pareja.</li>
                    <li>Se atienden casos de celos, infidelidad, dificultades en la comunicación, agresión, dificultades en la intimidad y separación, entre otros.</li>
                  </ul>',
  ),
  'terapia-familiar' => 
  array (
    'titulo' => 'Terapia familiar',
    'categoria' => 'adultos',
    'imagen' => 'images/terapia-familiar-2.webp',
    'contenido' => '<p>La psicoterapia sistémica familiar es un proceso de mejora en el que se usan diferentes técnicas según la situación actual de la familia.</p>
<ul>
                    <li>Incluye <strong>8 sesiones al mes</strong> (<strong>2 veces por semana</strong>) de <strong>45 minutos</strong> cada una.</li>
                    <li>Al terminar se entrega un <strong>informe de evolución</strong> de la psicoterapia familiar.</li>
                    <li>Se atienden casos relacionados con estilos de crianza, dificultades de comunicación dentro y fuera de la familia, agresión, expresión inadecuada de las emociones, separación o divorcio, entre otros.</li>
                  </ul>',
  ),
  'taller-de-plastilina' => 
  array (
    'titulo' => 'Taller de plastilina',
    'categoria' => 'talleres',
    'imagen' => 'images/plastilina-1.webp',
    'contenido' => '<p>Dirigido a niños. Estimula la imaginación, la libre expresión, la atención y la concentración mediante la creación, paso a paso, de personajes animados, paisajes y figuras de plastilina, habilidades que luego se reflejan en su desempeño en clase.</p>
<ul>
                    <li>Incluye <strong>8 sesiones al mes</strong> (<strong>2 veces por semana</strong>) de <strong>45 minutos</strong> cada una.</li>
                    <li>Al terminar, el psicólogo o la psicóloga entrega una <strong>constancia de participación</strong>.</li>
                    <li>También ofrecemos un programa de <strong>12 sesiones al mes</strong>, o sesiones sueltas.</li>
                  </ul>',
  ),
  'taller-de-plastilina-en-alto-relieve' => 
  array (
    'titulo' => 'Taller de plastilina en alto relieve',
    'categoria' => 'talleres',
    'imagen' => 'images/plastilina-3d-1.webp',
    'contenido' => '<p>Dirigido a niños. Los participantes crean paisajes y personajes en relieve sobre una base plana, lo que estimula la motricidad fina, la percepción espacial, la paciencia y la concentración.</p>
<ul>
                    <li>Incluye <strong>8 sesiones al mes</strong> (<strong>2 veces por semana</strong>) de <strong>45 minutos</strong> cada una.</li>
                    <li>Al terminar, el psicólogo o la psicóloga entrega una <strong>constancia de participación</strong>.</li>
                    <li>También ofrecemos un programa de <strong>12 sesiones al mes</strong>, o sesiones sueltas.</li>
                  </ul>',
  ),
  'taller-de-atrapasuenos' => 
  array (
    'titulo' => 'Taller de atrapasueños',
    'categoria' => 'talleres',
    'imagen' => 'images/atrapa-suenos-1.webp',
    'contenido' => '<p>Dirigido a niños. Al tejer y decorar su propio atrapasueños, los participantes trabajan la motricidad fina, la paciencia y la concentración, y aprenden a expresar y manejar sus emociones y temores.</p>
<ul>
                    <li>Incluye <strong>8 sesiones al mes</strong> (<strong>2 veces por semana</strong>) de <strong>45 minutos</strong> cada una.</li>
                    <li>Al terminar, el psicólogo o la psicóloga entrega una <strong>constancia de participación</strong>.</li>
                    <li>También ofrecemos un programa de <strong>12 sesiones al mes</strong>, o sesiones sueltas.</li>
                  </ul>',
  ),
  'taller-de-habilidades-sociales' => 
  array (
    'titulo' => 'Taller de habilidades sociales',
    'categoria' => 'talleres',
    'imagen' => 'images/taller-habilidades-sociales.webp',
    'contenido' => '<p>Dirigido a niños. Mediante dinámicas grupales y juegos de roles, los participantes practican la comunicación asertiva, la empatía, el trabajo en equipo y la resolución de conflictos, fortaleciendo su autoestima y su relación con los demás.</p>
<ul>
                    <li>Incluye <strong>8 sesiones al mes</strong> (<strong>2 veces por semana</strong>) de <strong>45 minutos</strong> cada una.</li>
                    <li>Al terminar, el psicólogo o la psicóloga entrega una <strong>constancia de participación</strong>.</li>
                    <li>También ofrecemos un programa de <strong>12 sesiones al mes</strong>, o sesiones sueltas.</li>
                  </ul>',
  ),
  'taller-de-arteterapia' => 
  array (
    'titulo' => 'Taller de arteterapia',
    'categoria' => 'talleres',
    'imagen' => 'images/arteterapia.webp',
    'contenido' => '<p>Dirigido a niños. Usa el dibujo, la pintura y otras técnicas artísticas para expresar emociones que a veces son difíciles de poner en palabras, favoreciendo el autoconocimiento, la creatividad y la regulación emocional.</p>
<ul>
                    <li>Incluye <strong>8 sesiones al mes</strong> (<strong>2 veces por semana</strong>) de <strong>45 minutos</strong> cada una.</li>
                    <li>Al terminar, el psicólogo o la psicóloga entrega una <strong>constancia de participación</strong>.</li>
                    <li>También ofrecemos un programa de <strong>12 sesiones al mes</strong>, o sesiones sueltas.</li>
                  </ul>',
  ),
  'escuela-de-padres' => 
  array (
    'titulo' => 'Escuela de padres',
    'categoria' => 'talleres',
    'imagen' => 'images/escuela-de-padres.webp',
    'contenido' => '<p>La escuela de padres es un espacio de información, formación y reflexión sobre las funciones parentales, donde madres y padres se encuentran para reflexionar en grupo sobre la tarea educativa con sus hijos.</p>
<ul>
                    <li>Incluye <strong>4 sesiones al mes</strong> (<strong>1 vez por semana</strong>) de <strong>45 minutos</strong> cada una.</li>
                    <li>Al finalizar se sortea una <strong>consulta psicológica gratuita</strong>; el psicólogo o la psicóloga coordina con el ganador las fechas disponibles.</li>
                    <li>También ofrecemos un programa de <strong>8 sesiones al mes</strong>, o sesiones sueltas.</li>
                  </ul>',
  ),
);
