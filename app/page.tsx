const featuredProjects = [
  {
    number: "01",
    title: "Ken",
    type: "Android voice assistant",
    summary:
      "A lightweight assistant for calls, apps, alarms, reminders and message drafts, with safer contact matching built in.",
    stack: "Java 17 · Android SDK · Speech APIs",
  },
  {
    number: "02",
    title: "Daymark",
    type: "Student planning system",
    summary:
      "A web and Android planner that turns assignments into schedules, milestones, reminders and workload-risk signals.",
    stack: "PHP · MySQL · Java · Android · SQLite",
  },
  {
    number: "03",
    title: "BOTECH Digital Campus",
    type: "School management platform",
    summary:
      "Role-based tools for administrators, teachers and students to manage academics, notices, marks and results.",
    stack: "PHP · MariaDB · JavaScript · Bootstrap",
  },
  {
    number: "04",
    title: "RichCare",
    type: "Hospital management system",
    summary:
      "Connected workflows for appointments, records, laboratory results, prescriptions, billing and staff administration.",
    stack: "PHP · MySQL · JavaScript · Bootstrap",
  },
];

const additionalProjects = [
  ["Trenchkid Support Foundation", "Nonprofit CMS, Paystack donations and multi-factor admin access"],
  ["Handout Ordering System", "Student ordering, payments, receipts and role-based reporting"],
  ["Student Record System", "Java OOP, file persistence, testing and UML documentation"],
];

const skillGroups = [
  {
    title: "Build",
    items: ["Java 17", "PHP", "JavaScript", "Android SDK", "HTML & CSS", "REST APIs"],
  },
  {
    title: "Data",
    items: ["MySQL", "MariaDB", "SQLite", "Data modelling", "SQL", "Migrations"],
  },
  {
    title: "Network",
    items: ["Cisco Packet Tracer", "IPv4 & subnetting", "VLANs", "DHCP & DNS", "NAT & PAT", "Troubleshooting"],
  },
  {
    title: "Secure",
    items: ["Role-based access", "MFA", "Input validation", "Session security", "Audit logs", "Least privilege"],
  },
];

export default function Home() {
  return (
    <main>
      <header className="site-header">
        <a className="brand" href="#top" aria-label="Kennedy Awine, back to top">
          KAA<span>.</span>
        </a>
        <nav aria-label="Primary navigation">
          <a href="#work">Work</a>
          <a href="#capabilities">Skills</a>
          <a href="#about">About</a>
        </nav>
        <a className="location" href="#contact">
          Accra, Ghana <span aria-hidden="true">↘</span>
        </a>
      </header>

      <section className="hero" id="top">
        <div className="eyebrow">
          <span>Portfolio / 2026</span>
          <span className="status"><i /> Building practical systems</span>
        </div>
        <div className="hero-grid">
          <div>
            <p className="kicker">Software developer</p>
            <h1>Kennedy<br />Adosibe<br /><em>Awine</em></h1>
          </div>
          <div className="hero-aside">
            <p className="intro">
              I build useful software for education, healthcare and community
              organisations—then strengthen it with an engineer&apos;s eye for
              networks and security.
            </p>
            <a className="text-link" href="#work">
              Explore selected work <span aria-hidden="true">↓</span>
            </a>
            <div className="discipline-list" aria-label="Professional focus">
              <span>01 / Software</span>
              <span>02 / Networks</span>
              <span>03 / Security</span>
            </div>
          </div>
        </div>
      </section>

      <section className="signal-strip" aria-label="Profile summary">
        <div><strong>7</strong><span>End-to-end projects</span></div>
        <div><strong>4</strong><span>Core disciplines</span></div>
        <div><strong>CCNA</strong><span>Learning path in progress</span></div>
        <div><strong>BTech</strong><span>Computer Science</span></div>
      </section>

      <section className="section work" id="work">
        <div className="section-heading">
          <p className="section-label">01 / Selected work</p>
          <h2>Systems built for<br /><em>real workflows.</em></h2>
          <p>
            From student planning to clinical operations, each project starts
            with a practical problem and ends with a usable system.
          </p>
        </div>

        <div className="project-list">
          {featuredProjects.map((project) => (
            <article className="project" key={project.title}>
              <div className="project-topline">
                <span>{project.number}</span>
                <span>{project.type}</span>
              </div>
              <h3>{project.title}</h3>
              <p>{project.summary}</p>
              <div className="project-stack">{project.stack}</div>
            </article>
          ))}
        </div>

        <div className="more-work">
          <p className="section-label">Also built</p>
          {additionalProjects.map(([title, summary], index) => (
            <div className="compact-project" key={title}>
              <span>0{index + 5}</span>
              <strong>{title}</strong>
              <p>{summary}</p>
            </div>
          ))}
        </div>
      </section>

      <section className="section capabilities" id="capabilities">
        <div className="section-heading compact">
          <p className="section-label">02 / Capabilities</p>
          <h2>Across the<br /><em>whole system.</em></h2>
        </div>
        <div className="skills-grid">
          {skillGroups.map((group, groupIndex) => (
            <div className="skill-group" key={group.title}>
              <div className="skill-heading">
                <span>0{groupIndex + 1}</span>
                <h3>{group.title}</h3>
              </div>
              <ul>
                {group.items.map((skill) => <li key={skill}>{skill}</li>)}
              </ul>
            </div>
          ))}
        </div>
      </section>

      <section className="section about" id="about">
        <div className="about-copy">
          <p className="section-label">03 / Beyond the code</p>
          <h2>Building toward<br /><em>secure infrastructure.</em></h2>
          <p>
            Alongside full-stack and Android development, I am building practical
            networking skills through the Cisco CCNA path and Packet Tracer labs.
            My focus includes addressing, VLANs, routing, DHCP, DNS, NAT and
            structured troubleshooting.
          </p>
          <p>
            Security is part of the design—not an afterthought. My projects apply
            role-based access, multi-factor authentication, validation, session
            protection, audit logging and least-privilege thinking.
          </p>
        </div>
        <div className="education">
          <p className="section-label">Education</p>
          <article>
            <span>Current</span>
            <h3>Bachelor of Technology<br />in Computer Science</h3>
            <p>Accra Technical University</p>
          </article>
          <article>
            <span>Technical training</span>
            <h3>Computer Hardware</h3>
            <p>Bolgatanga Technical Institute</p>
          </article>
        </div>
      </section>

      <section className="contact" id="contact">
        <p className="section-label">04 / Let&apos;s connect</p>
        <div>
          <h2>Practical ideas.<br /><em>Reliable systems.</em></h2>
          <p>
            Based in Accra, Ghana, and interested in software development,
            networking, cybersecurity and infrastructure-focused work.
          </p>
        </div>
        <a href="#top" className="top-link" aria-label="Back to top">
          ↑
        </a>
      </section>

      <footer>
        <span>© 2026 Kennedy Adosibe Awine</span>
        <span>Software · Networks · Security</span>
      </footer>
    </main>
  );
}
