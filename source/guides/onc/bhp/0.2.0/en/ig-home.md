# package:fhir.onc.bhp@0.2.0 | IG Home - FHIR R4

# 1. Home Page

* [Introduction](#introduction)
* [Background](#background)
* [Scope and Usage](#scope-and-usage)
* [Overview of Implementation Guide](#overview-of-implementation-guide)
* [Audience](#audience)
* [How to Read This Implementation Guide](#how-to-read-this-implementation-guide)
* [Limitations and Challenges](#limitations-and-challenges)
* [Privacy and Security Considerations](#privacy-and-security-considerations)
* [Dependencies on Other IGs](#dependencies-on-other-igs)
* [Authors and Project Team](#authors-and-project-team)
* [Acknowledgements](#acknowledgements)

## 1.1. Introduction

The United States Core Data for Interoperability (USCDI) Plus Behavioral Health (BH) dataset (also referred to as USCDI+ BH) aims to enhance the exchange and interoperability of behavioral health information across healthcare systems in the United States. Building on the USCDI foundation, this dataset addresses the unique needs and challenges associated with behavioral health data. It is designed to facilitate behavioral health integration with other healthcare services, support better clinical decision-making, and improve patient outcomes.

## 1.2. Background

Behavioral health, encompassing both acute and chronic mental health and substance use disorders, is a critical component of overall health and well-being. The increasing prevalence of these disorders necessitates robust information technology (IT) systems to support efficient and effective care. However, the fragmentation of behavioral health information has historically hindered the ability of healthcare providers to deliver comprehensive, coordinated care. In addition, behavioral health providers often lag in adopting health IT due to factors such as ineligibility for incentive programs and the complexity of documenting behavioral health encounters. These factors and others complicate the sharing of behavioral health data, impeding care coordination and integration of behavioral health with other health settings.

The USCDI+ BH dataset seeks to address this fragmentation by establishing, harmonizing, and advancing a core list of standardized, interoperable data elements to capture treatment data for adults, adolescents, and children with mental health and substance use disorders. The dataset development involved collaboration with diverse stakeholders, including behavioral health clinicians, patient advocacy groups, healthcare IT developers, and policymakers. This collaborative approach aimed to address the needs and priorities of all stakeholders while aligning with existing standards and certain regulations, where possible.

## 1.3. Scope and Usage

The USCDI+ Behavioral Health (BH) initiative is designed to facilitate the seamless integration and exchange of behavioral health data across various healthcare settings, including hospitals, outpatient clinics, behavioral health centers, substance use treatment facilities, integrated care settings, telehealth platforms, and Certified Community Behavioral Health Clinics (CCBHCs).

## 1.4. Overview of Implementation Guide

This BH FHIR implementation guide will use the profiles outlined in the [US Core Implementation Guide](https://www.hl7.org/fhir/us/core/uscdi.html). Where necessary, custom profiles are used to address needs specific to BH care. The developers will follow the [Cross Group Projects WG's variance request process](https://confluence.hl7.org/display/CGP/US+Core+Variance+Request+Process) and provide the US Realm Steering Committee with an approved rationale for deviation in the implementation guide where applicable.

It is recommended to review sections [How to Read This Implementation Guide](#how-to-read-this-implementation-guide) and [Limitations and Challenges](#limitations-and-challenges) below before exploring.

## 1.5. Audience

This informational IG is intended to illustrate the use of FHIR standards to exchange USCDI+ BH elements. The IG maximizes existing FHIR standards and provides newly developed FHIR profiles and elements to address data requirements specific to BH. The IG is intended for a technical audience working with behavioral health data using the USCDI+ framework. The IG authors seek feedback on the usefulness of the user story, the completeness of the crosswalk to FHIR elements, applicable behavioral health specific terminology, and the usability of the example FHIR references for each data element.

Researchers, quality improvement staff, and policymakers can also benefit from a basic understanding of how this guide presents BH data elements to support data collection and analysis.

Standardizing behavioral health data through this IG aims to improve data exchange and interoperability in the behavioral health ecosystem, ultimately contributing to improved patient care and outcomes.

Discussions on the use of this IG take place regularly on the BHIT calls. Implementers are invited to participate in the discussions and the testing activities. Readers who wish to make a comment or suggestion regarding the IG are encouraged to submit them through [GitHub Issue submission page](https://github.com/lantanagroup/astp-bhp/issues) for this IG.

## 1.6. How to Read This Implementation Guide

The Implementation Guide contains multiple sections to help readers use the IG, including a description of the IG’s intended audience, scope, and guidance for implementing USCDI+BH elements using FHIR standards. The table below lists major sections of the IG and relevant audiences for each section.

| | | | |
| :--- | :--- | :--- | :--- |
| User Story | [Summary](ig-user_story-summary_story.md) | A summary of the behavioral health user story that informed the development of this implementation guide | General and Introductory |
| User Story | [Quick Facts](ig-user_story-quick_facts.md) | A list of key points from the behavioral health user story that informed the development of this implementation guide | General and Introductory |
| User Story | [Full Care Story](ig-user_story-full_story.md) | The complete behavioral health user care story used in the development of this implementation guide | General |
| Background | [USCDI+ BH Elements](ig-background-uscdi_bh_elements.md) | A list of USCDI+ Behavioral Health elements used in the implementation guide, covering data classes likeclinical notes and vital signs. Each element includes descriptions, purposes, and examples, supporting structured health information management and sharing | Technical |
| Technical Artifacts | [USCDI+ BH to FHIR Examples](ig-technical_artifacts-bh_to_fhir_examples.md) | This table links USCDI+ behavioral health data elements to their corresponding FHIR elements, with examples and narratives showing their practical application. It ensures accurate and interoperable healthcare data across systems | Technical |
| Technical Artifacts | [USCDI+ BH to Suggestive FHIR Profiles](ig-technical_artifacts-bh_to_fhir_profiles.md) | Draft proposals for profiles supporting USCDI + Behavioral Health Data Elements | Detailed Technical |
| Technical Artifacts | [FHIR Artifacts](ig-technical_artifacts-artifacts.md) | An index of the FHIR artifacts included in this implementation guide | Detailed Technical |
| Specification | [Downloads](ig-downloads.md) | Downloads | Detailed Technical |

## 1.7. Limitations and Challenges

This section outlines the limitations and challenges encountered when developing this Implementation Guide. It highlights topics like the complexities in standardizing health assessments across various clinical practices and the use of specific resources like DocumentReference in FHIR to manage different types of clinical documents. By acknowledging these challenges, the IG aims to provide users with a clear understanding of the decisions made, the potential constraints implementers they may encounter, and the collective work to be done to standardize Behavioral Health data.

* The **health status assessments** included in this Implementation Guide (IG) were chosen based on their availability in widely recognized clinical coding standards, such as LOINC and SNOMED. We acknowledge that the assessments presented here are not the only ones applicable within their respective categories, nor may they be the most commonly used in the field. This limitation reflects the inherent challenges in standardizing health assessments across diverse clinical practices.
* Many prominent **health status assessments** are proprietary and licensed material, this will be a challenge in further development.
* In the **FHIR examples** provided in this IG, the DocumentReference resource is utilized to supply metadata about various documents, enabling their discovery and management within a system. These resources employ the Attachment datatype, which stores the content type and a base64 encoded representation of the binary content. The types of documents that can be represented this way include but aren’t limited to: 
* PDF documents
* Scanned paper and digital records of faxes
* Clinical notes in various forms
* Image, video, and audio files (e.g., JPEG, GIF, MP4, MP3)
* Non-standard formats (e.g., CSV, RTF, WORD)
 
* It’s important to note that these FHIR examples are annotated in the FHIR narrative, of the technical artifacts sections, as “..._encoded (base64)_”.

## 1.8. Privacy and Security Considerations

Implementers **SHOULD** be familiar with and adhere primarily to any security and privacy guidelines defined below:

* [Security & Privacy module](http://hl7.org/fhir/R4/secpriv-module.html)
* [Security Principles](http://hl7.org/fhir/R4/security.html)
* [Implementer's Checklist](http://hl7.org/fhir/R4/safety.html)

Issues or concerns regarding privacy, security, and safety should use the [Health IT Feedback and Inquiry Portal](https://inquiry.healthit.gov/support/plugins/servlet/desk/portal/2) to submit feedback or inquiries.

## 1.9. Dependencies on Other IGs

| | | |
| :--- | :--- | :--- |
| [US Core](https://hl7.org/fhir/us/core/STU6.1/) | 6.1.0 | Where possible, all profiles in this IG are either derived from US Core 6.1.0 or aligned with that release and future releases as much as possible. U.S. Core also sets expectations for a variety of referenced resources and establishes baseline conformance expectations. |
| [Structured Document Capture (SDC)](http://hl7.org/fhir/uv/sdc/) | 3.0.0 | SDC is the basis for mapping QuestionnaireResponses to Observations and Conditions. SDC also provides guidance around how questionnaires can be created with support for score calculation, conditional behavior, specific rendering expectations, etc. |
| [SDOH Clinical Care](https://hl7.org/fhir/us/sdoh-clinicalcare/STU2.1) | 2.1.0 | In some cases, where profiles could not be derived from US Core, SDOH Clinical Care profiles are referenced. |
| [HL7 FHIR R4](http://hl7.org/fhir/R4/index.html) | R4 | In some cases, where profiles could not be derived from US Core, base FHIR resources may be used. |

## 1.10. Authors and Project Team

| | | |
| :--- | :--- | :--- |
| Name | Role | Organization |
| Llew Brown | Contributor | Next Level Health Innovations |
| JaMor Hairston | IG Author | Next Level Health Innovations |
| Claudia Hall | IG Author | Next Level Health Innovations |
| Eva Keeling | Contributor | Next Level Health Innovations |
| Susan Matney | Contributor | Next Level Health Innovations |
| Tiara Halstead | Contributor | Next Level Health Innovations |
| Michelle Zancan | Contributor | Next Level Health Innovations |
| Aaron Nusstein | Primary Author | Lantana Consulting Group |
| David deRoode | Contributor | Lantana Consulting Group |
| Laura Goubeaux | Contributor | Lantana Consulting Group |
| Patrick Joyce | Contributor | Lantana Consulting Group |
| Lori Haberman | Project Sponsor Contact | Assistant Secretary for Technology Policy / Office of the National Coordinator for Health IT (ASTP/ONC) |
| Christopher Muir | Project Sponsor Contact | Assistant Secretary for Technology Policy / Office of the National Coordinator for Health IT (ASTP/ONC) |
| Dantrell Simmons | Project Sponsor Contact | Substance Abuse and Mental Health Services Administration (SAMHSA) |
| Talisha Searcy | Project Sponsor Contact | Assistant Secretary for Technology Policy / Office of the National Coordinator for Health IT (ASTP/ONC) |
| Brett Andriesen | Project Sponsor Contact | Assistant Secretary for Technology Policy / Office of the National Coordinator for Health IT (ASTP/ONC) |
| Leliveld Emeni | Project Sponsor Contact | Assistant Secretary for Technology Policy / Office of the National Coordinator for Health IT (ASTP/ONC) |

## 1.11. Acknowledgements

Next Level Health Innovations and Lantana Consulting Group developed and produced this informational FHIR Implementation Guide (IG) for the Behavioral Health (BH) domain based on the data elements developed for USCDI+ BH. The guide explains the mapping and use of the USCDI+ elements in FHIR. The project is funded by the Substance Abuse and Mental Health Services Administration (SAMHSA) as part of the Behavioral Health Information Technology (BHIT) Initiative, in collaboration with the Assistant Secretary for Technology Policy/Office of the National Coordinator for Health Information Technology (ASTP/ONC). The BHIT is intended to advance health information technology (IT) in behavioral health care and practice settings. The FHIR IG was also developed with input from the HL7 Electronic Health Record (EHR) Work Group Behavioral Health Project Team, which included federal, local, and private BH-focused professionals.

Health Level Seven, HL7, CDA, CCD, and FHIR are registered trademarks of Health Level Seven International in the US Trademark Office.

This guide includes SNOMED CT content, copyright © 2002+ International Health Terminology Standards Development Organisation (IHTSDO), and distributed by agreement between IHTSDO and HL7. This agreement does not cover the implementer's use of SNOMED CT.

This guide contains content from [LOINC](http://loinc.org). LOINC is copyright © 1995-2024, Regenstrief Institute, Inc., and the Logical Observation Identifiers Names and Codes (LOINC) Committee. It is available at no cost under the license at [https://loinc.org/kb/license](https://loinc.org/kb/license/). LOINC® is a registered United States trademark of Regenstrief Institute, Inc.

